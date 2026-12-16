@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Tambah ').$title)

@section('content')
    <form method="POST" action="{{ $item->exists ? route("admin.{$route}.update", $item) : route("admin.{$route}.store") }}" class="space-y-6">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Konten">
                    <x-admin.translatable name="title" label="Judul" :model="$item" required maxlength="150" />
                    <x-admin.translatable name="description" label="Deskripsi" :model="$item" type="textarea" :rows="3" maxlength="1000" />
                </x-admin.card>
                <x-admin.card title="Ikon"><x-admin.icon-picker :value="$item->icon" /></x-admin.card>
            </div>
            <div>
                <x-admin.card title="Pengaturan">
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$item->sort_order" required />
                    <x-admin.toggle name="is_active" label="Aktif" :checked="$item->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.'.$route.'.index')" />
    </form>
@endsection
