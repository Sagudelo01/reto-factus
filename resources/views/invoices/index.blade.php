@extends('layouts.app')

@section('title', 'Facturas')

@section('content')
    <div class="reveal mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Facturas</h1>
            <p class="text-sm text-muted">Facturas creadas y validadas ante la DIAN, y borradores locales.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="rounded-md bg-accent px-4 py-2 text-sm font-medium text-accent-fg transition-colors hover:opacity-90">Nueva factura</a>
    </div>

    <section class="reveal grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Resumen">
        <div class="rounded-xl border border-border bg-surface p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">Facturas emitidas</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums">{{ $issued }}</p>
        </div>
        <div class="rounded-xl border border-border bg-surface p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">Total facturado</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums">$ {{ number_format($billed, 2) }}</p>
        </div>
        <div class="rounded-xl border border-border bg-surface p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-muted">Borradores</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums" data-drafts-count>0</p>
        </div>
    </section>

    <section class="reveal mt-6 hidden" data-drafts-section style="animation-delay:.04s">
        <h2 class="mb-2 text-sm font-semibold">Borradores</h2>
        <div class="overflow-hidden rounded-xl border border-dashed border-border bg-surface">
            <ul data-drafts-list class="divide-y divide-border text-sm"></ul>
        </div>
    </section>

    @if ($invoices->isNotEmpty())
        <div class="reveal mt-6 flex flex-wrap items-center gap-3" style="animation-delay:.06s">
            <div class="relative min-w-48 flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" data-search placeholder="Buscar por número o cliente" class="w-full rounded-md border border-border bg-surface py-2 pl-9 pr-3 text-sm text-fg placeholder:text-muted focus:border-accent focus:outline-none">
            </div>
            <select data-filter-status class="rounded-md border border-border bg-surface px-2 py-2 text-sm text-fg">
                <option value="">Todos los estados</option>
                <option value="1">Validadas</option>
                <option value="0">Pendientes</option>
            </select>
            <select data-sort class="rounded-md border border-border bg-surface px-2 py-2 text-sm text-fg">
                <option value="date-desc">Más recientes</option>
                <option value="date-asc">Más antiguas</option>
                <option value="total-desc">Mayor total</option>
                <option value="total-asc">Menor total</option>
            </select>
            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" data-show-archived class="h-4 w-4 rounded border-border"> Archivadas
            </label>
            <a href="{{ route('invoices.export') }}" class="ml-auto inline-flex items-center gap-1.5 rounded-md border border-border px-3 py-2 text-sm font-medium transition-colors hover:bg-surface-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/></svg>Exportar CSV
            </a>
        </div>

        <div class="reveal mt-4 overflow-x-auto rounded-xl border border-border bg-surface shadow-sm" style="animation-delay:.08s">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="border-b border-border bg-surface-2 text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Número</th><th class="px-4 py-3 font-medium">Cliente</th>
                        <th class="px-4 py-3 text-right font-medium">Total</th><th class="px-4 py-3 font-medium">Estado</th>
                        <th class="px-4 py-3 font-medium">Fecha</th><th class="px-4 py-3 text-right font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody data-invoice-rows>
                    @foreach ($invoices as $invoice)
                        <tr class="border-t border-border transition-colors hover:bg-surface-2"
                            data-row data-id="{{ $invoice->id }}" data-status="{{ $invoice->is_validated ? '1' : '0' }}"
                            data-date="{{ $invoice->created_at->timestamp }}" data-total="{{ (float) $invoice->total }}"
                            data-text="{{ Str::lower(($invoice->number ?? '').' '.($invoice->customer_name ?? '').' '.$invoice->customer_identification) }}">
                            <td class="px-4 py-3 font-mono text-xs">{{ $invoice->number ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $invoice->customer_name ?? '—' }}</span>
                                <span class="block text-xs text-muted">{{ $invoice->customer_identification }}</span>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">$ {{ number_format((float) $invoice->total, 2) }}</td>
                            <td class="px-4 py-3">
                                @if ($invoice->is_validated)
                                    <span class="rounded-full bg-success/15 px-2 py-0.5 text-xs font-medium text-success">Validada</span>
                                @else
                                    <span class="rounded-full bg-warning/15 px-2 py-0.5 text-xs font-medium text-warning">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-3 text-sm">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="font-medium text-accent transition-colors hover:opacity-80">Ver</a>
                                    @if ($invoice->number)
                                        <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" rel="noopener" class="font-medium text-accent transition-colors hover:opacity-80">PDF</a>
                                    @endif
                                    <form method="POST" action="{{ route('invoices.duplicate', $invoice) }}" class="inline">@csrf<button type="submit" class="font-medium text-muted transition-colors hover:text-fg">Duplicar</button></form>
                                    <button type="button" data-archive="{{ $invoice->id }}" class="font-medium text-muted transition-colors hover:text-fg">Archivar</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p data-no-results class="hidden px-4 py-10 text-center text-sm text-muted">Ninguna factura coincide con la búsqueda.</p>
        </div>
    @else
        <div class="reveal mt-6 rounded-xl border border-dashed border-border bg-surface p-12 text-center" data-empty>
            <svg class="mx-auto h-16 w-16 text-muted" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="14" y="10" width="36" height="44" rx="4"/><path d="M38 10v10h10M22 30h20M22 38h20M22 46h12"/>
                <circle cx="48" cy="48" r="9" fill="var(--surface)"/><path d="m44 48 3 3 5-6"/>
            </svg>
            <p class="mt-3 text-sm text-muted">Aún no hay facturas. Crea la primera para enviarla a la DIAN en modo sandbox.</p>
            <a href="{{ route('invoices.create') }}" class="mt-4 inline-block rounded-md bg-accent px-4 py-2 text-sm font-medium text-accent-fg transition-colors hover:opacity-90">Crear factura</a>
        </div>
    @endif
@endsection

@section('scripts')
    @vite(['resources/js/invoices.js'])
@endsection
