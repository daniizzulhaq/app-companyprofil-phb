@extends('layouts.admin')
@section('title', 'Paket Harga')

@section('content')
    <x-admin.page-header description="Tombol pesan otomatis membuka WhatsApp dengan nama paket.">
        <a href="{{ route('admin.pricing-plans.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah Paket</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari paket..." />

    <x-admin.table :paginator="$plans">
        <x-slot:head>
            <th class="admin-th">Paket</th><th class="admin-th">Layanan</th><th class="admin-th">Harga</th><th class="admin-th">Urutan</th><th class="admin-th">Status</th><th class="admin-th"></th>
        </x-slot:head>
        @foreach ($plans as $plan)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <p class="font-semibold text-ink">{{ $plan->name_id }}
                        @if ($plan->is_popular)<span class="ml-2 rounded-full bg-primary/15 px-2 py-0.5 text-xs font-bold text-primary-dark">Populer</span>@endif
                    </p>
                    <p class="text-xs text-slate-500">{{ count($plan->features_id ?? []) }} fitur</p>
                </td>
                <td class="admin-td">{{ $plan->service?->title_id ?? '—' }}</td>
                <td class="admin-td whitespace-nowrap font-semibold">{{ rupiah($plan->price) }} <span class="font-normal text-slate-500">{{ $plan->period_id }}</span></td>
                <td class="admin-td">{{ $plan->sort_order }}</td>
                <td class="admin-td"><x-admin.status :active="$plan->is_active" /></td>
                <td class="admin-td"><x-admin.actions :edit="route('admin.pricing-plans.edit', $plan)" :delete="route('admin.pricing-plans.destroy', $plan)" /></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
