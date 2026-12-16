@extends('layouts.admin')
@section('title', 'Testimoni')

@section('content')
    <x-admin.page-header>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tambah Testimoni</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari nama atau isi..." />

    <x-admin.table :paginator="$testimonials">
        <x-slot:head><th class="admin-th">Klien</th><th class="admin-th">Testimoni</th><th class="admin-th">Rating</th><th class="admin-th">Status</th><th class="admin-th"></th></x-slot:head>
        @foreach ($testimonials as $testimonial)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <div class="flex items-center gap-3">
                        @if ($testimonial->photo)
                            <img src="{{ media_url($testimonial->photo) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                        @else
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-secondary text-sm font-bold text-white">{{ mb_substr($testimonial->name, 0, 1) }}</span>
                        @endif
                        <div><p class="font-semibold text-ink">{{ $testimonial->name }}</p><p class="text-xs text-slate-500">{{ $testimonial->position }}</p></div>
                    </div>
                </td>
                <td class="admin-td"><p class="max-w-md truncate">{{ $testimonial->content_id }}</p></td>
                <td class="admin-td whitespace-nowrap text-primary">{{ str_repeat('★', $testimonial->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></td>
                <td class="admin-td"><x-admin.status :active="$testimonial->is_active" /></td>
                <td class="admin-td"><x-admin.actions :edit="route('admin.testimonials.edit', $testimonial)" :delete="route('admin.testimonials.destroy', $testimonial)" /></td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
