@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-6">
        @csrf
        @if ($service->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Konten">
                    <x-admin.translatable name="title" label="Judul" :model="$service" required maxlength="150" />
                    <x-admin.translatable name="description" label="Deskripsi singkat" :model="$service" type="textarea" :rows="3" maxlength="1000" />
                    <x-admin.translatable name="features" label="Daftar fitur" :model="$service" type="lines" :rows="5" help="Satu fitur per baris." />
                </x-admin.card>
                <x-admin.card title="Ikon">
                    <x-admin.icon-picker :value="$service->icon" />
                </x-admin.card>
            </div>
            <div>
                <x-admin.card title="Pengaturan">
                    <x-admin.select name="category" label="Kategori / divisi" :options="config('site.service_categories')" :value="$service->category" required />
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$service->sort_order" required help="Angka kecil tampil lebih dulu." />
                    <x-admin.toggle name="is_active" label="Aktif" help="Tampilkan di website." :checked="$service->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.services.index')" />
    </form>
@endsection
