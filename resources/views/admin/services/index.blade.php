@extends('layouts.admin')
@section('title', 'Layanan')

@section('content')
    <x-admin.page-header description="Layanan tampil dalam 2 divisi: AI Access Solutions & Software Development.">
        <a href="{{ route('admin.services.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah Layanan</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari layanan...">
        <select name="category" class="admin-input sm:w-56" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (config('site.service_categories') as $key => $label)
                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </x-admin.search>

    <x-admin.table :paginator="$services">
        <x-slot:head>
            <th class="admin-th">Layanan</th><th class="admin-th">Kategori</th><th class="admin-th">Urutan</th><th class="admin-th">Status</th><th class="admin-th"></th>
        </x-slot:head>
        @foreach ($services as $service)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary/5 text-secondary"><x-icon :name="$service->icon" class="h-5 w-5" /></span>
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $service->title_id }}</p>
                            <p class="max-w-md truncate text-xs text-slate-500">{{ $service->description_id }}</p>
                        </div>
                    </div>
                </td>
                <td class="admin-td whitespace-nowrap">{{ config('site.service_categories.'.$service->category) }}</td>
                <td class="admin-td">{{ $service->sort_order }}</td>
                <td class="admin-td"><x-admin.status :active="$service->is_active" /></td>
                <td class="admin-td"><x-admin.actions :edit="route('admin.services.edit', $service)" :delete="route('admin.services.destroy', $service)" message="Layanan {{ $service->title_id }} akan dihapus. Paket harga terkait akan kehilangan relasi layanan." /></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
