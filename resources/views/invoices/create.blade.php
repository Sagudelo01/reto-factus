@extends('layouts.app')

@section('title', 'Nueva factura')

@php
    $oldItems = old('items', [['code_reference' => '', 'name' => '', 'quantity' => '1', 'price' => '', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94']]);
    $municipalitiesByDept = collect($catalogs->municipalities())->groupBy('department.name');
@endphp

@section('content')
    <div class="mb-6">
        <a href="{{ route('invoices.index') }}" class="text-sm text-slate-500 hover:text-slate-900">&larr; Facturas</a>
        <h1 class="mt-1 text-2xl font-semibold">Nueva factura</h1>
        <p class="text-sm text-slate-500">Se crea y valida ante la DIAN en modo sandbox.</p>
    </div>

    @if ($rangesError)
        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
            No se pudieron cargar los rangos de numeración: {{ $rangesError }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
            <p class="font-medium">Revisa los campos marcados.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('invoices.store') }}" class="space-y-6" id="invoice-form">
        @csrf

        {{-- Numbering range + reference --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">Numeración</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Rango de numeración</span>
                    <select name="numbering_range_id" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($ranges as $range)
                            <option value="{{ $range['id'] }}" @selected(old('numbering_range_id') == $range['id'])>
                                {{ $range['document'] ?? 'Factura' }} · {{ $range['prefix'] ?? '' }} ({{ $range['from'] ?? '' }}–{{ $range['to'] ?? '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('numbering_range_id')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Código de referencia</span>
                    <input name="reference_code" value="{{ old('reference_code', 'FACT-'.now()->format('Ymd-His')) }}" required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                    @error('reference_code')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
            </div>
        </section>

        {{-- Customer --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">Cliente</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Tipo de persona</span>
                    <select name="customer[legal_organization_code]" id="legal_organization_code" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($catalogs->legalOrganizations() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.legal_organization_code', '2') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Tipo de documento</span>
                    <select name="customer[identification_document_code]" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($catalogs->identificationDocuments() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.identification_document_code', '13') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Identificación</span>
                    <input name="customer[identification]" value="{{ old('customer.identification') }}" required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                    @error('customer.identification')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">DV <span class="text-slate-400">(opcional, NIT)</span></span>
                    <input name="customer[dv]" value="{{ old('customer.dv') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                </label>
                <label class="block text-sm" data-person="2">
                    <span class="mb-1 block font-medium">Nombre</span>
                    <input name="customer[names]" value="{{ old('customer.names') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                    @error('customer.names')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm" data-person="1" hidden>
                    <span class="mb-1 block font-medium">Razón social</span>
                    <input name="customer[company]" value="{{ old('customer.company') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                    @error('customer.company')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Correo <span class="text-slate-400">(opcional)</span></span>
                    <input name="customer[email]" type="email" value="{{ old('customer.email') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                    @error('customer.email')<span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Teléfono <span class="text-slate-400">(opcional)</span></span>
                    <input name="customer[phone]" value="{{ old('customer.phone') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="mb-1 block font-medium">Dirección <span class="text-slate-400">(opcional)</span></span>
                    <input name="customer[address]" value="{{ old('customer.address') }}"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Municipio <span class="text-slate-400">(opcional)</span></span>
                    <select name="customer[municipality_code]" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        <option value="">— Seleccionar —</option>
                        @foreach ($municipalitiesByDept as $department => $municipalities)
                            <optgroup label="{{ $department }}">
                                @foreach ($municipalities as $municipality)
                                    <option value="{{ $municipality['code'] }}" @selected(old('customer.municipality_code') == $municipality['code'])>{{ $municipality['name'] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Tributo</span>
                    <select name="customer[tribute_code]" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($catalogs->tributes() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.tribute_code', 'ZZ') == $code)>{{ $code }} · {{ $name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        {{-- Payment --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-semibold">Pago</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Forma de pago</span>
                    <select name="payment_form" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($catalogs->paymentForms() as $code => $name)
                            <option value="{{ $code }}" @selected(old('payment_form', '1') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">
                    <span class="mb-1 block font-medium">Método de pago</span>
                    <select name="payment_method_code" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">
                        @foreach ($catalogs->paymentMethods() as $code => $name)
                            <option value="{{ $code }}" @selected(old('payment_method_code', '10') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        {{-- Items --}}
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Ítems</h2>
                <button type="button" id="add-item" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-50">Agregar ítem</button>
            </div>
            @error('items')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="text-slate-500">
                        <tr>
                            <th class="pb-2 font-medium">Código</th>
                            <th class="pb-2 font-medium">Descripción</th>
                            <th class="pb-2 text-right font-medium">Cant.</th>
                            <th class="pb-2 text-right font-medium">Precio</th>
                            <th class="pb-2 text-right font-medium">% Desc.</th>
                            <th class="pb-2 text-right font-medium">IVA %</th>
                            <th class="pb-2 font-medium">Unidad</th>
                            <th class="pb-2 text-right font-medium">Total</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        @foreach ($oldItems as $i => $item)
                            @include('invoices.partials.item-row', ['i' => $i, 'item' => $item, 'catalogs' => $catalogs])
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex justify-end">
                <dl class="w-full max-w-xs space-y-1 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Base gravable</dt><dd class="tabular-nums" data-total="taxable">$ 0.00</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">IVA</dt><dd class="tabular-nums" data-total="tax">$ 0.00</dd></div>
                    <div class="flex justify-between border-t border-slate-200 pt-1 font-semibold"><dt>Total</dt><dd class="tabular-nums" data-total="total">$ 0.00</dd></div>
                </dl>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <label class="block text-sm">
                <span class="mb-1 block font-medium">Observación <span class="text-slate-400">(opcional)</span></span>
                <textarea name="observation" rows="2" maxlength="500" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none">{{ old('observation') }}</textarea>
            </label>
        </section>

        <div class="flex justify-end gap-3">
            <a href="{{ route('invoices.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Cancelar</a>
            <button type="submit" id="submit-btn" class="rounded-md bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-700 disabled:opacity-60">
                Crear y validar factura
            </button>
        </div>
    </form>

    {{-- Template for new item rows --}}
    <template id="item-template">
        @include('invoices.partials.item-row', ['i' => '__INDEX__', 'item' => ['code_reference' => '', 'name' => '', 'quantity' => '1', 'price' => '', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94'], 'catalogs' => $catalogs])
    </template>

    <script>
        (function () {
            const body = document.getElementById('items-body');
            const template = document.getElementById('item-template');
            const form = document.getElementById('invoice-form');
            const money = (n) => '$ ' + n.toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            let index = {{ count($oldItems) }};

            function recalc() {
                let taxable = 0, tax = 0;
                body.querySelectorAll('[data-row]').forEach((row) => {
                    const q = parseFloat(row.querySelector('[data-f="quantity"]').value) || 0;
                    const p = parseFloat(row.querySelector('[data-f="price"]').value) || 0;
                    const d = parseFloat(row.querySelector('[data-f="discount_rate"]').value) || 0;
                    const t = parseFloat(row.querySelector('[data-f="tax_rate"]').value) || 0;
                    const base = q * p * (1 - d / 100);
                    const lineTax = base * t / 100;
                    taxable += base;
                    tax += lineTax;
                    row.querySelector('[data-line-total]').textContent = money(base + lineTax);
                });
                document.querySelector('[data-total="taxable"]').textContent = money(taxable);
                document.querySelector('[data-total="tax"]').textContent = money(tax);
                document.querySelector('[data-total="total"]').textContent = money(taxable + tax);
            }

            document.getElementById('add-item').addEventListener('click', () => {
                const html = template.innerHTML.replaceAll('__INDEX__', index++);
                body.insertAdjacentHTML('beforeend', html);
                recalc();
            });

            body.addEventListener('input', recalc);
            body.addEventListener('click', (e) => {
                if (e.target.closest('[data-remove]')) {
                    if (body.querySelectorAll('[data-row]').length > 1) {
                        e.target.closest('[data-row]').remove();
                        recalc();
                    }
                }
            });

            // Toggle name / company fields by person type.
            const personSelect = document.getElementById('legal_organization_code');
            function togglePerson() {
                document.querySelectorAll('[data-person]').forEach((el) => {
                    el.hidden = el.getAttribute('data-person') !== personSelect.value;
                });
            }
            personSelect.addEventListener('change', togglePerson);
            togglePerson();

            form.addEventListener('submit', () => {
                document.getElementById('submit-btn').disabled = true;
                document.getElementById('submit-btn').textContent = 'Enviando a la DIAN…';
            });

            recalc();
        })();
    </script>
@endsection
