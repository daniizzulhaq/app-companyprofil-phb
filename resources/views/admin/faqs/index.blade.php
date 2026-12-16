@extends('layouts.admin')
@section('title', 'FAQ')

@section('content')
    <x-admin.page-header description="Urutkan dengan kolom Urutan (angka kecil tampil lebih dulu).">
        <a href="{{ route('admin.faqs.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah FAQ</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari pertanyaan..." />

    <x-admin.table :paginator="$faqs">
        <x-slot:head><th class="admin-th w-16">#</th><th class="admin-th">Pertanyaan</th><th class="admin-th">Status</th><th class="admin-th"></th></x-slot:head>
        @foreach ($faqs as $faq)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td font-semibold text-slate-400">{{ $faq->sort_order }}</td>
                <td class="admin-td">
                    <p class="font-semibold text-ink">{{ $faq->question_id }}</p>
                    <p class="max-w-2xl truncate text-xs text-slate-500">{{ $faq->answer_id }}</p>
                </td>
                <td class="admin-td"><x-admin.status :active="$faq->is_active" /></td>
                <td class="admin-td"><x-admin.actions :edit="route('admin.faqs.edit', $faq)" :delete="route('admin.faqs.destroy', $faq)" /></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
