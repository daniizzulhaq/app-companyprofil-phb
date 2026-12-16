@props(['name', 'label' => 'Gambar', 'current' => null, 'help' => null, 'removable' => null, 'required' => false, 'accept' => 'image/jpeg,image/png,image/webp', 'maxKb' => null, 'aspect' => 'aspect-video'])
@php $maxKb ??= config('site.image.max_upload_kb', 4096); @endphp
<div x-data="imagePreview(@js($current))">
    <span class="admin-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</span>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="{{ $aspect }} flex w-full max-w-[16rem] shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
            <template x-if="preview"><img :src="preview" alt="Preview" class="h-full w-full object-contain"></template>
            <template x-if="!preview"><x-icon name="photo" class="h-10 w-10 text-slate-300" /></template>
        </div>
        <div class="flex-1 space-y-2">
            <input type="file" name="{{ $name }}" accept="{{ $accept }}" @change="pick($event, {{ $maxKb }})" @required($required)
                   class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-secondary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-secondary-dark">
            <p class="text-xs text-slate-500">{{ $help ?? 'JPG, PNG atau WebP, maks. '.round($maxKb / 1024, 1).' MB. Otomatis dikompres & dikonversi ke WebP.' }}</p>
            <p x-show="error" x-text="error" class="text-sm text-red-600"></p>
            <x-admin.error :name="$name" />
            @if ($removable && $current)
                <label class="inline-flex items-center gap-2 text-sm text-red-600">
                    <input type="checkbox" name="{{ $removable }}" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500"> Hapus gambar saat ini
                </label>
            @endif
        </div>
    </div>
</div>
