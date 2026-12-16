@props(['back' => null, 'label' => 'Simpan'])
<div class="sticky bottom-0 z-20 -mx-4 mt-6 flex items-center justify-end gap-3 border-t border-slate-200 bg-white/90 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
    @if ($back)<a href="{{ $back }}" class="btn-outline !py-2.5">Batal</a>@endif
    <button type="submit" class="btn-primary !py-2.5" x-data="{ busy: false }" @click="setTimeout(() => busy = true, 0)" :class="busy && 'opacity-70'">{{ $label }}</button>
</div>
