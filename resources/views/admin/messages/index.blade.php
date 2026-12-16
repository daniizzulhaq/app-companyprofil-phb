@extends('layouts.admin')
@section('title', 'Pesan Masuk')

@section('content')
    <x-admin.page-header description="Pesan dari form kontak website." />

    <x-admin.search placeholder="Cari nama, email, atau isi pesan...">
        <select name="status" class="admin-input sm:w-44" onchange="this.form.submit()">
            <option value="">Semua pesan</option>
            <option value="unread" @selected(request('status') === 'unread')>Belum dibaca</option>
            <option value="read" @selected(request('status') === 'read')>Sudah dibaca</option>
        </select>
    </x-admin.search>

    <x-admin.table :paginator="$messages" empty="Belum ada pesan.">
        <x-slot:head><th class="admin-th">Pengirim</th><th class="admin-th">Pesan</th><th class="admin-th">Diterima</th><th class="admin-th"></th></x-slot:head>
        @foreach ($messages as $message)
            <tr @class(['cursor-pointer hover:bg-slate-50/60', 'bg-primary/5' => ! $message->isRead()]) onclick="if (!event.target.closest('a,button,form')) window.location='{{ route('admin.messages.show', $message) }}'">
                <td class="admin-td">
                    <div class="flex items-center gap-2">
                        @unless ($message->isRead())<span class="h-2 w-2 shrink-0 rounded-full bg-primary" title="Belum dibaca"></span>@endunless
                        <div>
                            <p @class(['text-ink', 'font-bold' => ! $message->isRead(), 'font-medium' => $message->isRead()])>{{ $message->name }}</p>
                            <p class="text-xs text-slate-500">{{ $message->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="admin-td">
                    <p class="max-w-md truncate"><span class="font-medium text-ink">{{ $message->subject ?: '(tanpa subjek)' }}</span> — <span class="text-slate-500">{{ $message->message }}</span></p>
                </td>
                <td class="admin-td whitespace-nowrap text-slate-500" title="{{ $message->created_at->translatedFormat('d M Y H:i') }}">{{ $message->created_at->diffForHumans() }}</td>
                <td class="admin-td">
                    <x-admin.actions :delete="route('admin.messages.destroy', $message)" message="Pesan dari {{ $message->name }} akan dihapus permanen.">
                        <a href="{{ route('admin.messages.show', $message) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Buka"><x-icon name="eye" class="h-5 w-5" /></a>
                    </x-admin.actions>
                </td>
            </tr>
        @endforeach
    </x-admin.table>
@endsection
