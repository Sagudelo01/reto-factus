@extends('layouts.app')

@section('title', 'Facturas')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold">Facturas</h1>
            <p class="text-sm text-slate-500">Facturas electrónicas creadas y validadas ante la DIAN.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
            Nueva factura
        </a>
    </div>

    @if ($invoices->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="text-sm text-slate-500">Aún no hay facturas. Crea la primera para enviarla a la DIAN en modo sandbox.</p>
            <a href="{{ route('invoices.create') }}" class="mt-4 inline-block rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                Crear factura
            </a>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Número</th>
                        <th class="px-4 py-3 font-medium">Cliente</th>
                        <th class="px-4 py-3 text-right font-medium">Total</th>
                        <th class="px-4 py-3 font-medium">Estado</th>
                        <th class="px-4 py-3 font-medium">Fecha</th>
                        <th class="px-4 py-3 text-right font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-3 font-mono text-xs">{{ $invoice->number ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $invoice->customer_name ?? '—' }}</span>
                                <span class="block text-xs text-slate-500">{{ $invoice->customer_identification }}</span>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">$ {{ number_format((float) $invoice->total, 2) }}</td>
                            <td class="px-4 py-3">
                                @if ($invoice->is_validated)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">Validada</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-3 text-sm">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="font-medium text-slate-700 hover:text-slate-900">Ver</a>
                                    @if ($invoice->number)
                                        <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" rel="noopener" class="font-medium text-slate-700 hover:text-slate-900">PDF</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
