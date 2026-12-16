@extends('layouts.admin')
@section('title', $portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio')

@section('content')
    <form method="POST" action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}" enctype="multipart/form-data" class="space-y-6"
          x-data="slugger(@js(old('slug', $portfolio->slug)), @js($portfolio->exists))">
        @csrf
        @if ($portfolio->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Konten">
                    <div @input="if ($event.target.name === 'title_id') fromTitle($event.target.value)">
                        <x-admin.translatable name="title" label="Judul proyek" :model="$portfolio" required maxlength="150" />
                    </div>
                    <div>
                        <label for="slug" class="admin-label">Slug URL</label>
                        <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary">
                            <span class="hidden shrink-0 bg-slate-50 px-3 py-2.5 text-sm text-slate-500 sm:block">/portofolio/</span>
                            <input id="slug" name="slug" type="text" x-model="slug" @input="touched = true" class="w-full border-0 text-sm focus:ring-0" placeholder="otomatis-dari-judul">
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Dibuat otomatis dari judul (Indonesia). Boleh diubah.</p>
                        <x-admin.error name="slug" />
                    </div>
                    <x-admin.translatable name="excerpt" label="Ringkasan" :model="$portfolio" type="textarea" :rows="2" maxlength="500" help="Tampil di kartu & modal portofolio." />
                    <x-admin.translatable name="description" label="Deskripsi lengkap" :model="$portfolio" type="editor" :rows="8" />
                </x-admin.card>

                <x-admin.card title="Gambar">
                    <x-admin.image name="image" label="Gambar utama" :current="$portfolio->image ? media_url($portfolio->image) : null" :required="! $portfolio->exists" help="Rasio 3:2 / 4:3 disarankan. Otomatis dikompres ke WebP." />

                    <div x-data="multiPreview">
                        <span class="admin-label">Tambah ke galeri</span>
                        <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" @change="pick($event)"
                               class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-secondary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-secondary-dark">
                        <p class="mt-1.5 text-xs text-slate-500">Bisa pilih beberapa sekaligus (maks. 12).</p>
                        <x-admin.error name="gallery" />
                        @error('gallery.*')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                        <div class="mt-3 grid grid-cols-3 gap-3 sm:grid-cols-5" x-show="previews.length">
                            <template x-for="src in previews" :key="src"><img :src="src" class="aspect-[4/3] w-full rounded-lg object-cover ring-2 ring-primary/40"></template>
                        </div>
                    </div>
                </x-admin.card>
            </div>

            <div class="space-y-6">
                <x-admin.card title="Detail Proyek">
                    <x-admin.select name="category" label="Kategori" :options="config('site.portfolio_categories')" :value="$portfolio->category" required />
                    <x-admin.input name="client" label="Klien" :value="$portfolio->client" maxlength="150" />
                    <x-admin.input name="technologies" label="Teknologi" :value="implode(', ', (array) old('technologies', $portfolio->technologies ?? []))" help="Pisahkan dengan koma: Laravel, Flutter, MySQL" />
                    <x-admin.input name="demo_url" type="url" label="Link demo" :value="$portfolio->demo_url" placeholder="https://" />
                    <x-admin.input name="project_date" type="date" label="Tanggal proyek" :value="$portfolio->project_date?->format('Y-m-d')" />
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$portfolio->sort_order" required />
                    <x-admin.toggle name="is_active" label="Aktif" :checked="$portfolio->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.portfolios.index')" />
    </form>

    @if ($portfolio->exists && $portfolio->images->isNotEmpty())
        <x-admin.card title="Galeri Saat Ini" class="mt-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($portfolio->images as $image)
                    <div class="group relative overflow-hidden rounded-xl">
                        <img src="{{ media_url($image->path) }}" alt="" loading="lazy" class="aspect-[4/3] w-full object-cover">
                        <form method="POST" action="{{ route('admin.portfolio-images.destroy', $image) }}" class="absolute right-2 top-2"
                              x-data @submit.prevent="$dispatch('confirm-delete', { form: $el, message: 'Gambar ini akan dihapus dari galeri.' })">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/90 text-red-600 shadow hover:bg-white" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </x-admin.card>
    @endif
@endsection

@include('admin.partials.editor')
