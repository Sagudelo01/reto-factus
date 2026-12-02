@extends('layouts.app')

@section('title', 'Factura '.($invoice->number ?? ''))

@section('content')
    <div class="reveal mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('invoices.index') }}" class="text-sm text-slate-500 transition-colors hover:text-slate-900 dark:hover:text-white">&larr; Facturas</a>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Factura {{ $invoice->number ?? $invoice->reference_code }}</h1>
        </div>
        <div class="flex gap-2">
            @if ($invoice->number)
                <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" rel="noopener" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500">Ver PDF</a>
            @endif
            @if ($invoice->public_url)
                <a href="{{ $invoice->public_url }}" target="_blank" rel="noopener" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium transition-colors hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">Vista pública</a>
            @endif
        </div>
    </div>

    <div class="reveal grid gap-4 sm:grid-cols-3" style="animation-delay:.04s">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">Estado</p>
            @if ($invoice->is_validated)
                <p class="mt-1 flex items-center gap-2 text-lg font-semibold text-emerald-600 dark:text-emerald-400">
                    <span class="animate-pop grid h-6 w-6 place-items-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    Validada
                </p>
            @else
                <p class="mt-1 text-lg font-semibold text-amber-600 dark:text-amber-400">Pendiente</p>
            @endif
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">CUFE</p>
            <p class="mt-1 break-all font-mono text-xs">{{ $invoice->cufe ?? '—' }}</p>
        </div>
    </div>

    <div class="reveal mt-4 grid gap-4 lg:grid-cols-2" style="animation-delay:.08s">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-semibold">Cliente</h2>
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400">Nombre</dt><dd class="text-right">{{ $invoice->customer_name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400">Identificación</dt><dd class="text-right">{{ $invoice->customer_identification ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400">Referencia</dt><dd class="text-right">{{ $invoice->reference_code }}</dd></div>
            </dl>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-semibold">Totales</h2>
            @php $totals = $data['totals'] ?? []; @endphp
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400">Base gravable</dt><dd class="text-right tabular-nums">$ {{ number_format((float) ($totals['taxable_amount'] ?? 0), 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400">Impuestos</dt><dd class="text-right tabular-nums">$ {{ number_format((float) ($totals['tax_amount'] ?? 0), 2) }}</dd></div>
                <div class="flex justify-between gap-4 border-t border-slate-100 pt-1 font-semibold dark:border-slate-800"><dt>Total</dt><dd class="text-right tabular-nums">$ {{ number_format((float) $invoice->total, 2) }}</dd></div>
            </dl>
        </div>
    </div>

    @if (! empty($data['items']))
        <div class="reveal mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900" style="animation-delay:.12s">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-medium">Descripción</th>
                        <th class="px-4 py-3 text-right font-medium">Cantidad</th>
                        <th class="px-4 py-3 text-right font-medium">Precio</th>
                        <th class="px-4 py-3 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['items'] as $item)
                        <tr class="border-t border-slate-100 dark:border-slate-800">
                            <td class="px-4 py-3">{{ $item['name'] ?? '' }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $item['quantity'] ?? '' }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">$ {{ number_format((float) ($item['price'] ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">$ {{ number_format((float) ($item['total'] ?? 0), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
