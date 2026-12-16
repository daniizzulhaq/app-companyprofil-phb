@props(['name', 'label', 'checked' => false, 'help' => null])
@php $isOn = (bool) old($name, $checked); @endphp
<label class="flex cursor-pointer items-start gap-3" x-data="{ on: @js($isOn) }">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" x-model="on" @checked($isOn)>
    <span class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 rounded-full bg-slate-200 transition peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2">
        <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition" :class="on && 'translate-x-5'"></span>
    </span>
    <span>
        <span class="block text-sm font-medium text-slate-700">{{ $label }}</span>
        @if ($help)<span class="block text-xs text-slate-500">{{ $help }}</span>@endif
    </span>
</label>
