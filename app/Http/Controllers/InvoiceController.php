<?php

namespace App\Http\Controllers;

use App\Exceptions\FactusException;
use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Services\Catalogs;
use App\Services\FactusClient;
use App\Services\InvoiceCalculator;
use App\Services\InvoicePayload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        return view('invoices.index', [
            'invoices' => Invoice::latest()->get(),
        ]);
    }

    public function create(FactusClient $factus, Catalogs $catalogs): View
    {
        $ranges = [];
        $rangesError = null;

        try {
            $ranges = collect($factus->numberingRanges())
                ->filter(fn (array $range): bool => ! ($range['is_expired'] ?? false)
                    && str_contains((string) ($range['document'] ?? ''), 'Factura de Venta'))
                ->values()
                ->all();
        } catch (FactusException $e) {
            $rangesError = $e->getMessage();
        }

        return view('invoices.create', [
            'ranges' => $ranges,
            'rangesError' => $rangesError,
            'catalogs' => $catalogs,
        ]);
    }

    public function store(StoreInvoiceRequest $request, FactusClient $factus): RedirectResponse
    {
        $data = $request->validated();
        $totals = InvoiceCalculator::totals($data['items']);
        $payload = InvoicePayload::build($data, $totals['total']);

        try {
            $response = $factus->createInvoice($payload);
        } catch (FactusException $e) {
            Log::warning('Factus invoice validation failed', [
                'reference_code' => $data['reference_code'],
                'status' => $e->status,
                'message' => $e->getMessage(),
                'errors' => $e->errors,
            ]);

            return back()
                ->withInput()
                ->withErrors($e->errors)
                ->with('error', $e->getMessage())
                ->with('factus_errors', $e->labeledErrors());
        }

        $invoice = Invoice::fromFactusResponse($response);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('status', 'Factura creada y validada ante la DIAN.');
    }

    public function show(Invoice $invoice): View
    {
        return view('invoices.show', [
            'invoice' => $invoice,
            'data' => $invoice->api_response['data'] ?? [],
        ]);
    }

    public function pdf(Invoice $invoice, FactusClient $factus): Response|RedirectResponse
    {
        if (! $invoice->number) {
            return back()->with('error', 'Esta factura no tiene número asignado.');
        }

        try {
            $pdf = $factus->downloadPdf($invoice->number);
        } catch (FactusException $e) {
            return back()->with('error', $e->getMessage());
        }

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="factura-'.$invoice->number.'.pdf"',
        ]);
    }
}
