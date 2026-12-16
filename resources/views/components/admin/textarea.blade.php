@props(['name', 'label' => null, 'value' => null, 'rows' => 4, 'required' => false, 'help' => null])
<div>
    @if ($label)<label for="{{ $name }}" class="admin-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>@endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->class(['admin-input', '!border-red-300' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
    @if ($help)<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
    <x-admin.error :name="$name" />
</div>
