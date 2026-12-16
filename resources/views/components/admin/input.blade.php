@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])
@php $key = str_replace(['[', ']'], ['.', ''], $name); @endphp
<div>
    @if ($label)<label for="{{ $name }}" class="admin-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>@endif
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($key, $value) }}" @required($required)
           {{ $attributes->class(['admin-input', '!border-red-300' => $errors->has($key)]) }}>
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
    <x-admin.error :name="$name" />
</div>
