@extends('layouts.admin')
@section('title', $plan->exists ? 'Edit Paket Harga' : 'Tambah Paket Harga')

@section('content')
    <form method="POST" action="{{ $plan->exists ? route('admin.pricing-plans.update', $plan) : route('admin.pricing-plans.store') }}" class="space-y-6">
        @csrf
        @if ($plan->exists) @method('PUT') @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <x-admin.card title="Detail Paket">
                    <x-admin.translatable name="name" label="Nama paket" :model="$plan" required maxlength="150" />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.input name="price" label="Harga (Rp)" inputmode="numeric" :value="$plan->price" required help="Angka saja, mis. 3500000." />
                        <div class="sm:pt-0"><x-admin.translatable name="period" label="Periode" :model="$plan" maxlength="100" help="Mis. / bulan, / proyek." /></div>
                    </div>
                    <x-admin.translatable name="features" label="Daftar fitur" :model="$plan" type="lines" :rows="6" help="Satu fitur per baris." />
                </x-admin.card>
            </div>
            <div>
                <x-admin.card title="Pengaturan">
                    <x-admin.select name="service_id" label="Layanan terkait" :options="$services->mapWithKeys(fn ($s) => [$s->id => $s->title_id.' ('.strtoupper($s->category).')'])->all()" :value="$plan->service_id" placeholder="— Tanpa layanan —" help="Menentukan tab (AI / Software) di halaman harga." />
                    <x-admin.input name="sort_order" type="number" min="0" label="Urutan" :value="$plan->sort_order" required />
                    <x-admin.toggle name="is_popular" label="Tandai Populer" help="Kartu ditonjolkan dengan label Populer." :checked="$plan->is_popular" />
                    <x-admin.toggle name="is_active" label="Aktif" :checked="$plan->is_active" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.form-actions :back="route('admin.pricing-plans.index')" />
    </form>
@endsection
