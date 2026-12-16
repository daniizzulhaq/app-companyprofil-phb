@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
    <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Klien">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.input name="name" label="Nama" :value="$testimonial->name" required maxlength="100" />
                        <x-admin.input name="position" label="Jabatan / perusahaan" :value="$testimonial->position" maxlength="150" />
                    </div>
                    <x-admin.image name="photo" label="Foto (opsional)" :current="$testimonial->photo ? media_url($testimonial->photo) : null" removable="remove_photo" aspect="aspect-square" :max-kb="2048"
                                   help="Persegi, maks. 2 MB. Jika kosong, ditampilkan inisial nama." />
                </x-admin.card>
                <x-admin.card title="Isi Testimoni">
                    <x-admin.translatable name="content" label="Testimoni" :model="$testimonial" type="textarea" :rows="4" required maxlength="1500" />
                </x-admin.card>
            </div>
            <div>
                <x-admin.card title="Pengaturan">
                    <div x-data="{ rating: {{ (int) old('rating', $testimonial->rating) }} }">
                        <span class="admin-label">Rating <span class="text-red-500">*</span></span>
                        <input type="hidden" name="rating" :value="rating">
                        <div class="flex gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}" class="text-3xl leading-none transition" :class="rating >= {{ $i }} ? 'text-primary' : 'text-slate-200 hover:text-primary/50'" aria-label="{{ $i }} bintang">★</button>
                            @endfor
                        </div>
                        <x-admin.error name="rating" />
                    </div>
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$testimonial->sort_order" required />
                    <x-admin.toggle name="is_active" label="Aktif" :checked="$testimonial->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.testimonials.index')" />
    </form>
@endsection
