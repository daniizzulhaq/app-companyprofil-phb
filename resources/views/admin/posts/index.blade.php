@extends('layouts.admin')
@section('title', 'Blog')

@section('content')
    <x-admin.page-header>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary !py-2.5"><x-icon name="plus" class="h-4 w-4" stroke="2" /> Tulis Artikel</a>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari judul artikel...">
        <select name="status" class="admin-input sm:w-44" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="published" @selected(request('status') === 'published')>Publish</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
    </x-admin.search>

    <x-admin.table :paginator="$posts">
        <x-slot:head><th class="admin-th">Artikel</th><th class="admin-th">Status</th><th class="admin-th">Tanggal terbit</th><th class="admin-th"></th></x-slot:head>
        @foreach ($posts as $post)
            <tr class="hover:bg-slate-50/60">
                <td class="admin-td">
                    <div class="flex items-center gap-3">
                        <img src="{{ media_url($post->thumbnail, 'images/hero.svg') }}" alt="" loading="lazy" class="h-12 w-16 shrink-0 rounded-lg bg-slate-100 object-cover">
                        <div class="min-w-0"><p class="font-semibold text-ink">{{ $post->title_id }}</p><p class="text-xs text-slate-500">/blog/{{ $post->slug }}</p></div>
                    </div>
                </td>
                <td class="admin-td"><x-admin.status :active="$post->isPublished()" on="Publish" :off="$post->status === 'published' ? 'Terjadwal' : 'Draft'" /></td>
                <td class="admin-td whitespace-nowrap">{{ $post->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                <td class="admin-td">
                    <x-admin.actions :edit="route('admin.posts.edit', $post)" :delete="route('admin.posts.destroy', $post)">
                        @if ($post->isPublished())
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Lihat"><x-icon name="eye" class="h-5 w-5" /></a>
                        @endif
                    </x-admin.actions>
                </td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
