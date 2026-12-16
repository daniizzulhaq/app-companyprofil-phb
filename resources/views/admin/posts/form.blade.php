@extends('layouts.admin')
@section('title', $post->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
    <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-6"
          x-data="slugger(@js(old('slug', $post->slug)), @js($post->exists))">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Konten Artikel">
                    <div @input="if ($event.target.name === 'title_id') fromTitle($event.target.value)">
                        <x-admin.translatable name="title" label="Judul" :model="$post" required maxlength="200" />
                    </div>
                    <div>
                        <label for="slug" class="admin-label">Slug URL</label>
                        <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary">
                            <span class="hidden shrink-0 bg-slate-50 px-3 py-2.5 text-sm text-slate-500 sm:block">/blog/</span>
                            <input id="slug" name="slug" type="text" x-model="slug" @input="touched = true" class="w-full border-0 text-sm focus:ring-0" placeholder="otomatis-dari-judul">
                        </div>
                        <x-admin.error name="slug" />
                    </div>
                    <x-admin.translatable name="excerpt" label="Ringkasan" :model="$post" type="textarea" :rows="2" maxlength="500" help="Opsional. Jika kosong, diambil dari awal isi artikel." />
                    <x-admin.translatable name="content" label="Isi artikel" :model="$post" type="editor" :rows="14" required />
                </x-admin.card>
            </div>

            <div class="space-y-6">
                <x-admin.card title="Publikasi">
                    <x-admin.select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Publish']" :value="$post->status" required />
                    <x-admin.input name="published_at" type="datetime-local" label="Tanggal terbit" :value="$post->published_at?->format('Y-m-d\TH:i')" help="Kosongkan = sekarang saat dipublish. Tanggal di masa depan = terjadwal." />
                    @if ($post->exists && $post->isPublished())
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:underline">Lihat artikel <x-icon name="external" class="h-4 w-4" /></a>
                    @endif
                </x-admin.card>
                <x-admin.card title="Thumbnail">
                    <x-admin.image name="thumbnail" label="Gambar" :current="$post->thumbnail ? media_url($post->thumbnail) : null" removable="remove_thumbnail" help="Rasio 16:10 disarankan." />
                </x-admin.card>
                <x-admin.card title="SEO" description="Opsional, untuk versi Indonesia.">
                    <x-admin.input name="meta_title" label="Meta title" :value="$post->meta_title" maxlength="255" />
                    <x-admin.textarea name="meta_description" label="Meta description" :value="$post->meta_description" :rows="3" maxlength="300" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.posts.index')" label="Simpan Artikel" />
    </form>
@endsection

@include('admin.partials.editor')
