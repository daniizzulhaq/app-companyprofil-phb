@props(['name' => 'icon', 'value' => null, 'label' => 'Ikon'])
@php $selected = old($name, $value); @endphp
<div x-data="{ selected: @js($selected) }">
    <span class="admin-label">{{ $label }} <span class="text-red-500">*</span></span>
    <div class="grid grid-cols-5 gap-2 sm:grid-cols-7 lg:grid-cols-9">
        @foreach (\App\Support\Icons::CONTENT as $icon => $iconLabel)
            <label class="cursor-pointer" title="{{ $iconLabel }}">
                <input type="radio" name="{{ $name }}" value="{{ $icon }}" class="peer sr-only" x-model="selected" @checked($selected === $icon)>
                <span class="flex aspect-square items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-secondary hover:text-secondary peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:text-primary-dark peer-focus-visible:ring-2 peer-focus-visible:ring-primary">
                    <x-icon :name="$icon" class="h-6 w-6" />
                </span>
            </label>
        @endforeach
    </div>
    <p class="mt-2 text-xs text-slate-500">Dipilih: <span class="font-semibold text-slate-700" x-text="selected"></span></p>
    <x-admin.error :name="$name" />
</div>
