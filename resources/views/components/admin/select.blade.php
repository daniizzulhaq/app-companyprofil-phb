@props(['name', 'label' => null, 'options' => [], 'value' => null, 'placeholder' => null, 'required' => false, 'help' => null])
@php $selected = (string) old($name, $value); @endphp
<div>
    @if ($label)<label for="{{ $name }}" class="admin-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>@endif
    <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->class(['admin-input', '!border-red-300' => $errors->has($name)]) }}>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
    <x-admin.error :name="$name" />
</div>
