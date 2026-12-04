@extends('layouts.app')

@section('title', 'Factura '.($invoice->number ?? ''))

@section('content')
    <div class="reveal mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('invoices.index') }}" class="group inline-flex items-center gap-1 text-sm text-muted transition-colors hover:text-fg">
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>Facturas
            </a>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Factura {{ $invoice->number ?? $invoice->reference_code }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($invoice->number)
                <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" rel="noopener" class="rounded-md bg-accent px-4 py-2 text-sm font-medium text-accent-fg transition-colors hover:opacity-90">Ver PDF</a>
            @endif
            <form method="POST" action="{{ route('invoices.duplicate', $invoice) }}">@csrf<button type="submit" class="rounded-md border border-border px-4 py-2 text-sm font-medium transition-colors hover:bg-surface-2">Duplicar</button></form>
            @if ($invoice->public_url)
                <a href="{{ $invoice->public_url }}" target="_blank" rel="noopener" class="rounded-md border border-border px-4 py-2 text-sm font-medium transition-colors hover:bg-surface-2">Vista pública</a>
            @endif
        </div>
    </div>

    <div class="reveal grid gap-4 sm:grid-cols-3" style="animation-delay:.04s">
        <div class="rounded-xl border border-border bg-surface p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">Estado</p>
            @if ($invoice->is_validated)
                <p class="mt-1 flex items-center gap-2 text-lg font-semibold text-success">
                    <span class="animate-pop grid h-6 w-6 place-items-center rounded-full bg-success/15 text-success">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>Validada
                </p>
            @else
                <p class="mt-1 text-lg font-semibold text-warning">Pendiente</p>
            @endif
        </div>
        <div class="rounded-xl border border-border bg-surface p-4 shadow-sm sm:col-span-2">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">CUFE</p>
            <p class="mt-1 break-all font-mono text-xs">{{ $invoice->cufe ?? '—' }}</p>
        </div>
    </div>

    <div class="reveal mt-4 grid gap-4 lg:grid-cols-2" style="animation-delay:.08s">
        <div class="rounded-xl border border-border bg-surface p-5 shadow-sm">
            <h2 class="font-semibold">Cliente</h2>
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-muted">Nombre</dt><dd class="text-right">{{ $invoice->customer_name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Identificación</dt><dd class="text-right">{{ $invoice->customer_identification ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Referencia</dt><dd class="text-right">{{ $invoice->reference_code }}</dd></div>
            </dl>
        </div>
        <div class="rounded-xl border border-border bg-surface p-5 shadow-sm">
            <h2 class="font-semibold">Totales</h2>
            @php $totals = $data['totals'] ?? []; @endphp
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-muted">Base gravable</dt><dd class="text-right tabular-nums">$ {{ number_format((float) ($totals['taxable_amount'] ?? 0), 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Impuestos</dt><dd class="text-right tabular-nums">$ {{ number_format((float) ($totals['tax_amount'] ?? 0), 2) }}</dd></div>
                <div class="flex justify-between gap-4 border-t border-border pt-1 font-semibold"><dt>Total</dt><dd class="text-right tabular-nums">$ {{ number_format((float) $invoice->total, 2) }}</dd></div>
            </dl>
        </div>
    </div>

    @if (! empty($data['items']))
        <div class="reveal mt-4 overflow-x-auto rounded-xl border border-border bg-surface shadow-sm" style="animation-delay:.12s">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="border-b border-border bg-surface-2 text-muted">
                    <tr><th class="px-4 py-3 font-medium">Descripción</th><th class="px-4 py-3 text-right font-medium">Cantidad</th><th class="px-4 py-3 text-right font-medium">Precio</th><th class="px-4 py-3 text-right font-medium">Total</th></tr>
                </thead>
                <tbody>
                    @foreach ($data['items'] as $item)
                        <tr class="border-t border-border">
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
