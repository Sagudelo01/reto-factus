@extends('layouts.app')

@section('title', 'Nueva factura')

@php
    $oldItems = old('items', [['code_reference' => '', 'name' => '', 'quantity' => '1', 'price' => '', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94']]);
    $municipalitiesByDept = collect($catalogs->municipalities())->groupBy('department.name');
    $inputClass = 'w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-fg transition-colors placeholder:text-muted focus:border-accent focus:outline-none';
    $labels = [
        'numbering_range_id' => 'Rango de numeración', 'reference_code' => 'Código de referencia',
        'customer.identification' => 'Identificación', 'customer.dv' => 'DV', 'customer.names' => 'Nombre',
        'customer.company' => 'Razón social', 'customer.email' => 'Correo', 'customer.municipality_code' => 'Municipio',
        'customer.tribute_code' => 'Tributo', 'customer.identification_document_code' => 'Tipo de documento',
        'document' => 'Tipo de documento de la factura',
    ];
    $anchor = fn ($key) => 'f-'.str_replace(['.', '*'], '-', $key);
    $linkable = ['numbering_range_id', 'reference_code', 'customer.identification', 'customer.dv', 'customer.names', 'customer.company', 'customer.email', 'customer.municipality_code', 'customer.tribute_code', 'customer.identification_document_code', 'customer.legal_organization_code', 'payment_form', 'payment_method_code'];
    $card = 'reveal rounded-xl border border-border bg-surface p-5 shadow-sm';
@endphp

@section('content')
    <div class="reveal mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('invoices.index') }}" class="group inline-flex items-center gap-1 text-sm text-muted transition-colors hover:text-fg">
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>Facturas
            </a>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Nueva factura</h1>
            <p class="text-sm text-muted">Se crea y valida ante la DIAN en modo sandbox. Los campos con <span class="text-error">*</span> son obligatorios.</p>
        </div>
        <div class="w-full max-w-xs">
            <div class="flex items-center justify-between text-xs text-muted">
                <span data-progress-label>0 de 0 obligatorios</span>
                <span data-progress-pct>0%</span>
            </div>
            <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-surface-2">
                <div class="h-full rounded-full bg-accent transition-all duration-300" style="width:0%" data-progress-bar></div>
            </div>
        </div>
    </div>

    @if ($rangesError)
        <div class="reveal mb-6 rounded-lg border border-error/40 bg-error/10 px-4 py-3 text-sm text-error" role="alert">
            No se pudieron cargar los rangos de numeración: {{ $rangesError }}
        </div>
    @endif

    <div id="error-summary" class="reveal mb-6 rounded-lg border border-error/40 bg-error/10 px-4 py-3 text-sm text-error @unless($errors->any() || session('error')) hidden @endunless" role="alert" tabindex="-1">
        <p class="font-medium" data-summary-title>{{ session('error') ?? 'Hay campos por corregir:' }}</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5" data-summary-list>
            @foreach ($errors->getMessages() as $key => $messages)
                @php
                    $isItem = str_starts_with($key, 'items');
                    $target = $isItem ? 'items-body' : $anchor($key);
                    $canLink = $isItem || in_array($key, $linkable);
                    $prefix = ($labels[$key] ?? null) ? $labels[$key].': ' : '';
                @endphp
                @foreach ($messages as $message)
                    <li>
                        @if ($canLink)<a href="#{{ $target }}" class="font-medium underline underline-offset-2">{{ $prefix }}{{ $message }}</a>
                        @else<span>{{ $prefix }}{{ $message }}</span>@endif
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>

    <form method="POST" action="{{ route('invoices.store') }}" class="space-y-6" id="invoice-form" data-index-url="{{ route('invoices.index') }}" novalidate>
        @csrf

        <section class="{{ $card }}" style="animation-delay:.03s">
            <h2 class="font-semibold">Numeración</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-field label="Rango de numeración" name="numbering_range_id" :required="true" hint="Se usa el rango activo de Factura de Venta.">
                    <select id="f-numbering_range_id" name="numbering_range_id" required data-validate class="{{ $inputClass }}">
                        @foreach ($ranges as $range)
                            <option value="{{ $range['id'] }}" @selected(old('numbering_range_id') == $range['id'])>{{ $range['document'] ?? 'Factura' }} · {{ $range['prefix'] ?? '' }} ({{ $range['from'] ?? '' }}–{{ $range['to'] ?? '' }})</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Código de referencia" name="reference_code" :required="true" hint="Identificador único de esta factura.">
                    <input id="f-reference_code" name="reference_code" value="{{ old('reference_code', 'FACT-'.now()->format('Ymd-His')) }}" required data-validate class="{{ $inputClass }}">
                </x-field>
            </div>
        </section>

        <section class="{{ $card }}" style="animation-delay:.06s">
            <h2 class="font-semibold">Cliente</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-field label="Tipo de persona" name="customer.legal_organization_code" :required="true">
                    <select id="legal_organization_code" name="customer[legal_organization_code]" class="{{ $inputClass }}">
                        @foreach ($catalogs->legalOrganizations() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.legal_organization_code', '2') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Tipo de documento" name="customer.identification_document_code" :required="true">
                    <select id="identification_document_code" name="customer[identification_document_code]" data-validate class="{{ $inputClass }}">
                        @foreach ($catalogs->identificationDocuments() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.identification_document_code', '13') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Identificación" name="customer.identification" :required="true" hint="Cédula: 6–10 dígitos. NIT: 9–10 dígitos.">
                    <input id="f-customer-identification" name="customer[identification]" value="{{ old('customer.identification') }}" required data-validate class="{{ $inputClass }}">
                </x-field>
                <x-field label="DV" name="customer.dv" hint="Obligatorio para NIT (1 dígito).">
                    <input id="f-customer-dv" name="customer[dv]" value="{{ old('customer.dv') }}" inputmode="numeric" data-validate class="{{ $inputClass }}">
                </x-field>
                <div data-person="2">
                    <x-field label="Nombre" name="customer.names" :required="true" hint="Nombre completo del cliente.">
                        <input id="f-customer-names" name="customer[names]" value="{{ old('customer.names') }}" data-validate class="{{ $inputClass }}">
                    </x-field>
                </div>
                <div data-person="1" hidden>
                    <x-field label="Razón social" name="customer.company" :required="true" hint="Razón social registrada.">
                        <input id="f-customer-company" name="customer[company]" value="{{ old('customer.company') }}" data-validate class="{{ $inputClass }}">
                    </x-field>
                </div>
                <x-field label="Correo" name="customer.email" hint="Formato nombre@dominio.com.">
                    <input id="f-customer-email" name="customer[email]" type="email" value="{{ old('customer.email') }}" data-validate class="{{ $inputClass }}">
                </x-field>
                <x-field label="Teléfono" name="customer.phone">
                    <input id="f-customer-phone" name="customer[phone]" value="{{ old('customer.phone') }}" class="{{ $inputClass }}">
                </x-field>
                <div class="sm:col-span-2">
                    <x-field label="Dirección" name="customer.address">
                        <input id="f-customer-address" name="customer[address]" value="{{ old('customer.address') }}" class="{{ $inputClass }}">
                    </x-field>
                </div>
                <x-field label="Municipio" name="customer.municipality_code" :required="true" hint="Requerido por la DIAN.">
                    <select id="f-customer-municipality_code" name="customer[municipality_code]" required data-validate class="{{ $inputClass }}">
                        <option value="">— Seleccionar —</option>
                        @foreach ($municipalitiesByDept as $department => $municipalities)
                            <optgroup label="{{ $department }}">
                                @foreach ($municipalities as $municipality)
                                    <option value="{{ $municipality['code'] }}" @selected(old('customer.municipality_code') == $municipality['code'])>{{ $municipality['name'] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Tributo" name="customer.tribute_code" :required="true">
                    <select id="f-customer-tribute_code" name="customer[tribute_code]" class="{{ $inputClass }}">
                        @foreach ($catalogs->tributes() as $code => $name)
                            <option value="{{ $code }}" @selected(old('customer.tribute_code', 'ZZ') == $code)>{{ $code }} · {{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
            </div>
        </section>

        <section class="{{ $card }}" style="animation-delay:.09s">
            <h2 class="font-semibold">Pago</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-field label="Forma de pago" name="payment_form" :required="true">
                    <select name="payment_form" class="{{ $inputClass }}">
                        @foreach ($catalogs->paymentForms() as $code => $name)
                            <option value="{{ $code }}" @selected(old('payment_form', '1') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Método de pago" name="payment_method_code" :required="true">
                    <select name="payment_method_code" class="{{ $inputClass }}">
                        @foreach ($catalogs->paymentMethods() as $code => $name)
                            <option value="{{ $code }}" @selected(old('payment_method_code', '10') == $code)>{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
            </div>
        </section>

        <section class="{{ $card }}" style="animation-delay:.12s">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Ítems <span class="text-error">*</span></h2>
                <button type="button" id="add-item" class="rounded-md border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-surface-2">Agregar ítem</button>
            </div>
            @error('items')<p class="mt-2 text-xs text-error">{{ $message }}</p>@enderror
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="text-muted">
                        <tr>
                            <th class="pb-2 font-medium">Código</th><th class="pb-2 font-medium">Descripción</th>
                            <th class="pb-2 text-right font-medium">Cant.</th><th class="pb-2 text-right font-medium">Precio</th>
                            <th class="pb-2 text-right font-medium">% Desc.</th><th class="pb-2 text-right font-medium">IVA %</th>
                            <th class="pb-2 font-medium">Unidad</th><th class="pb-2 text-right font-medium">Total</th><th class="pb-2"></th>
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
                    <div class="flex justify-between"><dt class="text-muted">Base gravable</dt><dd class="tabular-nums" data-total="taxable">$ 0.00</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">IVA</dt><dd class="tabular-nums" data-total="tax">$ 0.00</dd></div>
                    <div class="flex justify-between border-t border-border pt-1 font-semibold"><dt>Total</dt><dd class="tabular-nums" data-total="total">$ 0.00</dd></div>
                </dl>
            </div>
        </section>

        <section class="{{ $card }}" style="animation-delay:.15s">
            <label class="block text-sm">
                <span class="mb-1 block font-medium">Observación <span class="text-muted">(opcional)</span></span>
                <textarea name="observation" rows="2" maxlength="500" class="{{ $inputClass }}">{{ old('observation') }}</textarea>
            </label>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <button type="button" id="save-draft" class="rounded-md border border-border px-4 py-2 text-sm font-medium transition-colors hover:bg-surface-2">Guardar borrador</button>
            <a href="{{ route('invoices.index') }}" class="rounded-md border border-border px-4 py-2 text-sm font-medium transition-colors hover:bg-surface-2">Cancelar</a>
            <button type="submit" id="submit-btn" class="inline-flex items-center gap-2 rounded-md bg-accent px-5 py-2 text-sm font-medium text-accent-fg transition-colors hover:opacity-90 disabled:opacity-60">
                <span class="spinner hidden" data-spinner></span>
                <span data-label>Crear y validar factura</span>
            </button>
        </div>
    </form>

    <template id="item-template">
        @include('invoices.partials.item-row', ['i' => '__INDEX__', 'item' => ['code_reference' => '', 'name' => '', 'quantity' => '1', 'price' => '', 'discount_rate' => '0', 'tax_rate' => '19', 'unit_measure_code' => '94'], 'catalogs' => $catalogs])
    </template>
@endsection

@section('scripts')
    @vite(['resources/js/invoice-form.js'])
@endsection
