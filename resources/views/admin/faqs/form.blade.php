@extends('layouts.admin')
@section('title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')

@section('content')
    <form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="space-y-6">
        @csrf
        @if ($faq->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="xl:col-span-2">
                <x-admin.card title="Pertanyaan & Jawaban">
                    <x-admin.translatable name="question" label="Pertanyaan" :model="$faq" required maxlength="500" />
                    <x-admin.translatable name="answer" label="Jawaban" :model="$faq" type="textarea" :rows="5" required maxlength="3000" />
                </x-admin.card>
            </div>
            <div>
                <x-admin.card title="Pengaturan">
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$faq->sort_order" required />
                    <x-admin.toggle name="is_active" label="Aktif" :checked="$faq->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.faqs.index')" />
    </form>
@endsection
