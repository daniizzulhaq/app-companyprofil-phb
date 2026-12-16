@extends('layouts.admin')
@section('title', 'Detail Pesan')

@php
    $greeting = 'Halo '.$message->name.', terima kasih telah menghubungi '.setting('company_name').'. ';
    $replyMail = 'mailto:'.$message->email.'?subject='.rawurlencode('Re: '.($message->subject ?: 'Pesan Anda')).'&body='.rawurlencode($greeting);
@endphp

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar</a>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="admin-card xl:col-span-2">
            <div class="border-b border-slate-100 p-6">
                <h2 class="font-heading text-xl font-bold text-ink">{{ $message->subject ?: '(tanpa subjek)' }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $message->created_at->translatedFormat('l, d F Y · H:i') }} ({{ $message->created_at->diffForHumans() }})</p>
            </div>
            <div class="whitespace-pre-line p-6 leading-relaxed text-slate-700">{{ $message->message }}</div>
        </div>

        <div class="space-y-6">
            <div class="admin-card p-6">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-lg font-bold text-white">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                    <div><p class="font-semibold text-ink">{{ $message->name }}</p><p class="text-sm text-slate-500">{{ $message->email }}</p></div>
                </div>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Telepon</dt><dd class="font-medium">{{ $message->phone ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">IP</dt><dd class="font-mono text-xs">{{ $message->ip_address ?: '—' }}</dd></div>
                </dl>
                <div class="mt-6 grid gap-2">
                    @if ($message->phone)
                        <a href="{{ wa_link($greeting, $message->phone) }}" target="_blank" rel="noopener" class="btn !bg-[#25D366] !py-2.5 text-white hover:!bg-[#1ebe5b]"><x-social-icon name="whatsapp" class="h-4 w-4" /> Balas via WhatsApp</a>
                    @endif
                    <a href="{{ $replyMail }}" class="btn-secondary !py-2.5"><x-icon name="envelope" class="h-4 w-4" /> Balas via Email</a>
                </div>
            </div>

            <div class="admin-card flex flex-wrap gap-2 p-4">
                <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-outline !py-2">{{ $message->isRead() ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}</button>
                </form>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" x-data @submit.prevent="$dispatch('confirm-delete', { form: $el, message: 'Pesan ini akan dihapus permanen.' })">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn !py-2 text-red-600 hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection
