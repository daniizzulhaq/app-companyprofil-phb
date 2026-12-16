@extends('layouts.admin')
@section('title', 'Portofolio')

@section('content')
    <x-admin.page-header>
        <a href="{{ route('admin.portfolios.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah Portofolio</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari judul atau klien...">
        <select name="category" class="admin-input sm:w-44" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (config('site.portfolio_categories') as $key => $label)
                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </x-admin.search>

    <x-admin.table :paginator="$portfolios">
        <x-slot:head><th class="admin-th">Proyek</th><th class="admin-th">Kategori</th><th class="admin-th">Galeri</th><th class="admin-th">Status</th><th class="admin-th"></th></x-slot:head>
        @foreach ($portfolios as $portfolio)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <div class="flex items-center gap-3">
                        <img src="{{ media_url($portfolio->image) }}" alt="" loading="lazy" class="h-12 w-16 shrink-0 rounded-lg bg-slate-100 object-cover">
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $portfolio->title_id }}</p>
                            <p class="text-xs text-slate-500">{{ $portfolio->client ?: '—' }} · /{{ $portfolio->slug }}</p>
                        </div>
                    </div>
                </td>
                <td class="admin-td">{{ config('site.portfolio_categories.'.$portfolio->category) }}</td>
                <td class="admin-td">{{ $portfolio->images_count }} foto</td>
                <td class="admin-td"><x-admin.status :active="$portfolio->is_active" /></td>
                <td class="admin-td">
                    <x-admin.actions :edit="route('admin.portfolios.edit', $portfolio)" :delete="route('admin.portfolios.destroy', $portfolio)" message="Portofolio beserta semua gambarnya akan dihapus permanen.">
                        <a href="{{ route('portfolio.show', $portfolio->slug) }}" target="_blank" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Lihat"><x-icon name="eye" class="h-5 w-5" /></a>
                    </x-admin.actions>
                </td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
