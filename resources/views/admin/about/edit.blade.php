@extends('layouts.admin')
@section('title', 'Tentang Kami')

@section('content')
    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <x-admin.card title="Konten Utama">
            <x-admin.translatable name="about_headline" label="Judul" required maxlength="150" />
            <x-admin.translatable name="about_description" label="Deskripsi" type="textarea" :rows="7" required help="Pisahkan paragraf dengan satu baris kosong." />
            <x-admin.image name="about_image" label="Gambar" :current="setting('about_image') ? media_url(setting('about_image')) : null" removable="remove_about_image"
                           help="Rasio 4:3 disarankan. Jika kosong, ditampilkan logo di atas latar navy." />
        </x-admin.card>

        <x-admin.card title="Visi, Misi & Nilai">
            <x-admin.translatable name="about_vision" label="Visi" type="textarea" :rows="3" />
            <x-admin.translatable name="about_mission" label="Misi" type="lines" :rows="5" help="Satu poin misi per baris." />
            <x-admin.translatable name="about_values" label="Nilai perusahaan" type="lines" :rows="5" help="Satu nilai per baris dengan format: Judul | Deskripsi" />
        </x-admin.card>

        <x-admin.form-actions label="Simpan" />
    </form>
@endsection
