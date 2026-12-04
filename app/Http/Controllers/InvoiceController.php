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
        $invoices = Invoice::latest()->get();

        return view('invoices.index', [
            'invoices' => $invoices,
            'issued' => $invoices->where('is_validated', true)->count(),
            'billed' => (float) $invoices->where('is_validated', true)->sum('total'),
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

    public function duplicate(Invoice $invoice): RedirectResponse
    {
        $data = $invoice->api_response['data'] ?? [];
        $customer = $data['customer'] ?? [];
        $code = fn ($value, $default = null) => is_array($value) ? ($value['code'] ?? $default) : ($value ?? $default);

        return redirect()
            ->route('invoices.create')
            ->withInput([
                'reference_code' => 'FACT-'.now()->format('Ymd-His'),
                'customer' => [
                    'identification_document_code' => $code($customer['identification_document'] ?? $customer['identification_document_code'] ?? null, '13'),
                    'identification' => $customer['identification'] ?? '',
                    'legal_organization_code' => $code($customer['legal_organization'] ?? $customer['legal_organization_code'] ?? null, '2'),
                    'names' => $customer['names'] ?? '',
                    'company' => $customer['company'] ?? '',
                    'tribute_code' => $code($customer['tribute'] ?? $customer['tribute_code'] ?? null, 'ZZ'),
                    'email' => $customer['email'] ?? '',
                    'phone' => $customer['phone'] ?? '',
                    'address' => $customer['address'] ?? '',
                    'municipality_code' => $code($customer['municipality'] ?? $customer['municipality_code'] ?? null),
                ],
                'items' => array_map(fn (array $item): array => [
                    'code_reference' => $item['code_reference'] ?? '',
                    'name' => $item['name'] ?? '',
                    'quantity' => $item['quantity'] ?? '1',
                    'price' => $item['price'] ?? '',
                    'discount_rate' => $item['discount_rate'] ?? '0',
                    'tax_rate' => $item['taxes'][0]['rates'][0]['rate'] ?? '0',
                    'unit_measure_code' => $item['unit_measure']['code'] ?? '94',
                    'standard_code' => $item['standard_code']['code'] ?? '999',
                ], $data['items'] ?? []),
            ])
            ->with('status', 'Factura duplicada como borrador. Revísala y vuelve a validarla (no modifica la factura original).');
    }

    public function export(): Response
    {
        $header = ['Número', 'Cliente', 'Identificación', 'Total', 'Estado', 'Fecha'];
        $rows = Invoice::latest()->get()->map(fn (Invoice $invoice): array => [
            $invoice->number,
            $invoice->customer_name,
            $invoice->customer_identification,
            number_format((float) $invoice->total, 2, '.', ''),
            $invoice->is_validated ? 'Validada' : 'Pendiente',
            $invoice->created_at->format('Y-m-d H:i'),
        ]);

        $csv = collect([$header])->merge($rows)
            ->map(fn (array $row): string => collect($row)
                ->map(fn ($cell): string => '"'.str_replace('"', '""', (string) $cell).'"')
                ->implode(','))
            ->implode("\n");

        return response($csv, 200, [
            'Content-Type' => 'text/csv;charset=utf-8',
            'Content-Disposition' => 'attachment; filename="facturas.csv"',
        ]);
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
