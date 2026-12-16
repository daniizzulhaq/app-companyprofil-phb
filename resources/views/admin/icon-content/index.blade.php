@extends('layouts.admin')
@section('title', $title)

@section('content')
    <x-admin.page-header>
        <a href="{{ route("admin.{$route}.create") }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah {{ $title }}</a>
    </x-admin.page-header>

    <x-admin.search :placeholder="'Cari '.strtolower($title).'...'" />

    <x-admin.table :paginator="$items">
        <x-slot:head>
            <th class="admin-th">{{ $title }}</th><th class="admin-th">Urutan</th><th class="admin-th">Status</th><th class="admin-th"></th>
        </x-slot:head>
        @foreach ($items as $item)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary/5 text-secondary"><x-icon :name="$item->icon" class="h-5 w-5" /></span>
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $item->title_id }}</p>
                            <p class="max-w-lg truncate text-xs text-slate-500">{{ $item->description_id }}</p>
                        </div>
                    </div>
                </td>
                <td class="admin-td">{{ $item->sort_order }}</td>
                <td class="admin-td"><x-admin.status :active="$item->is_active" /></td>
                <td class="admin-td"><x-admin.actions :edit="route('admin.'.$route.'.edit', $item)" :delete="route('admin.'.$route.'.destroy', $item)" /></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
