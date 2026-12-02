@extends('layouts.app')

@section('title', 'Facturas')

@section('content')
    <div class="reveal mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Facturas</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Facturas electrónicas creadas y validadas ante la DIAN.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500">
            Nueva factura
        </a>
    </div>

    @if ($invoices->isEmpty())
        <div class="reveal rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
            <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 4h8l4 4v12H4V4z"/><path d="M14 4v4h4M8 13h8M8 17h5"/></svg>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Aún no hay facturas. Crea la primera para enviarla a la DIAN en modo sandbox.</p>
            <a href="{{ route('invoices.create') }}" class="mt-4 inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-500">Crear factura</a>
        </div>
    @else
        <div class="reveal overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400">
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
                        <tr class="border-t border-slate-100 transition-colors hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3 font-mono text-xs">{{ $invoice->number ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $invoice->customer_name ?? '—' }}</span>
                                <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $invoice->customer_identification }}</span>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">$ {{ number_format((float) $invoice->total, 2) }}</td>
                            <td class="px-4 py-3">
                                @if ($invoice->is_validated)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Validada</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-3 text-sm">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="font-medium text-indigo-600 transition-colors hover:text-indigo-500 dark:text-indigo-400">Ver</a>
                                    @if ($invoice->number)
                                        <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" rel="noopener" class="font-medium text-indigo-600 transition-colors hover:text-indigo-500 dark:text-indigo-400">PDF</a>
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
