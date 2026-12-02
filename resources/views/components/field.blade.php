@props(['label', 'name', 'required' => false, 'hint' => null])
@php $id = 'f-'.str_replace(['.', '*'], '-', $name); @endphp
<label class="block text-sm" for="{{ $id }}">
    <span class="mb-1 block font-medium">{{ $label }}@if($required) <span class="text-rose-500" aria-hidden="true">*</span>@endif</span>
    {{ $slot }}
    @if ($hint)
        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</span>
    @endif
    <span class="mt-1 hidden text-xs text-rose-600 dark:text-rose-400" data-err-for="{{ $name }}" role="alert"></span>
    @error($name)
        <span class="mt-1 block text-xs text-rose-600 dark:text-rose-400">{{ $message }}</span>
    @enderror
</label>
