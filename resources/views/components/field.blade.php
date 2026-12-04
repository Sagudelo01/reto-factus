@props(['label', 'name', 'required' => false, 'hint' => null])
@php $id = 'f-'.str_replace(['.', '*'], '-', $name); @endphp
<label class="block text-sm" for="{{ $id }}">
    <span class="mb-1 flex items-center gap-1.5 font-medium">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
            <span class="ml-auto inline-flex items-center" data-status-for="{{ $name }}" aria-hidden="true">
                <svg data-pending class="h-4 w-4 text-muted/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/></svg>
                <svg data-ok hidden class="h-4 w-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
        @endif
    </span>
    {{ $slot }}
    @if ($hint)
        <span class="mt-1 block text-xs text-muted" data-hint-for="{{ $name }}">{{ $hint }}</span>
    @endif
    <span class="mt-1 hidden text-xs text-error" data-err-for="{{ $name }}" role="alert"></span>
    @error($name)
        <span class="mt-1 block text-xs text-error">{{ $message }}</span>
    @enderror
</label>
