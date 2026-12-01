<tr data-row class="border-t border-slate-100 align-top">
    <td class="py-2 pr-2">
        <input name="items[{{ $i }}][code_reference]" value="{{ $item['code_reference'] ?? '' }}" required aria-label="Código"
            class="w-24 rounded-md border border-slate-300 px-2 py-1.5 text-sm focus:border-slate-500 focus:outline-none">
    </td>
    <td class="py-2 pr-2">
        <input name="items[{{ $i }}][name]" value="{{ $item['name'] ?? '' }}" required aria-label="Descripción"
            class="w-full min-w-[9rem] rounded-md border border-slate-300 px-2 py-1.5 text-sm focus:border-slate-500 focus:outline-none">
    </td>
    <td class="py-2 pr-2">
        <input name="items[{{ $i }}][quantity]" data-f="quantity" value="{{ $item['quantity'] ?? '1' }}" type="number" step="0.01" min="0.01" required aria-label="Cantidad"
            class="w-20 rounded-md border border-slate-300 px-2 py-1.5 text-right text-sm focus:border-slate-500 focus:outline-none">
    </td>
    <td class="py-2 pr-2">
        <input name="items[{{ $i }}][price]" data-f="price" value="{{ $item['price'] ?? '' }}" type="number" step="0.01" min="0" required aria-label="Precio"
            class="w-28 rounded-md border border-slate-300 px-2 py-1.5 text-right text-sm focus:border-slate-500 focus:outline-none">
    </td>
    <td class="py-2 pr-2">
        <input name="items[{{ $i }}][discount_rate]" data-f="discount_rate" value="{{ $item['discount_rate'] ?? '0' }}" type="number" step="0.01" min="0" max="100" aria-label="Descuento"
            class="w-16 rounded-md border border-slate-300 px-2 py-1.5 text-right text-sm focus:border-slate-500 focus:outline-none">
    </td>
    <td class="py-2 pr-2">
        <select name="items[{{ $i }}][tax_rate]" data-f="tax_rate" aria-label="IVA"
            class="rounded-md border border-slate-300 px-2 py-1.5 text-sm focus:border-slate-500 focus:outline-none">
            @foreach ($catalogs->taxRates() as $rate)
                <option value="{{ $rate }}" @selected(($item['tax_rate'] ?? '19') == $rate)>{{ $rate }}%</option>
            @endforeach
        </select>
    </td>
    <td class="py-2 pr-2">
        <select name="items[{{ $i }}][unit_measure_code]" aria-label="Unidad"
            class="w-28 rounded-md border border-slate-300 px-2 py-1.5 text-sm focus:border-slate-500 focus:outline-none">
            @foreach ($catalogs->measurementUnits() as $unit)
                <option value="{{ $unit['code'] }}" @selected(($item['unit_measure_code'] ?? '94') == $unit['code'])>{{ $unit['name'] }}</option>
            @endforeach
        </select>
        <input type="hidden" name="items[{{ $i }}][standard_code]" value="999">
    </td>
    <td class="py-2 pr-2 text-right tabular-nums" data-line-total>$ 0.00</td>
    <td class="py-2 text-right">
        <button type="button" data-remove aria-label="Eliminar ítem" class="rounded-md p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600">✕</button>
    </td>
</tr>
