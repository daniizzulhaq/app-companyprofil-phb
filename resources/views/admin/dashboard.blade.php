@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="relative mb-8 overflow-hidden rounded-2xl bg-secondary-dark p-6 text-white sm:p-8">
        <div class="bg-network absolute inset-0" aria-hidden="true"></div>
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-white/60">Selamat datang kembali,</p>
                <h2 class="mt-1 font-heading text-2xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="mt-2 text-sm text-white/70">Kelola konten website {{ setting('company_name') }} dari sini.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn-primary self-start sm:self-auto">Lihat Website <x-icon name="external" class="h-4 w-4" /></a>
        </div>
    </div>

    @if (\Illuminate\Support\Facades\Hash::check('password', auth()->user()->password))
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 sm:flex-row sm:items-center sm:justify-between">
            <p><strong>Keamanan:</strong> Anda masih memakai password default. Segera ganti password akun admin.</p>
            <a href="{{ route('admin.account.edit') }}" class="font-semibold underline underline-offset-4">Ganti password</a>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="admin-card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-soft">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-secondary/5 text-secondary transition group-hover:bg-primary group-hover:text-secondary-dark"><x-icon :name="$stat['icon']" /></span>
                <span>
                    <span class="block font-heading text-2xl font-bold text-ink">{{ $stat['value'] }}</span>
                    <span class="block text-sm text-slate-500">{{ $stat['label'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="admin-card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h3 class="font-heading font-bold">Pesan Terbaru</h3>
                <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-secondary hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestMessages as $message)
                    <li>
                        <a href="{{ route('admin.messages.show', $message) }}" class="flex items-start gap-4 px-5 py-4 transition hover:bg-slate-50">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-secondary/5 text-sm font-bold text-secondary">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2">
                                    <span @class(['truncate text-sm', 'font-bold text-ink' => ! $message->isRead(), 'font-medium text-slate-700' => $message->isRead()])>{{ $message->name }}</span>
                                    @unless ($message->isRead())<span class="h-2 w-2 rounded-full bg-primary"></span>@endunless
                                    <span class="ml-auto shrink-0 text-xs text-slate-400">{{ $message->created_at->diffForHumans() }}</span>
                                </span>
                                <span class="mt-0.5 block truncate text-sm text-slate-500">{{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 80) }}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-12 text-center text-sm text-slate-500">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </div>

        <div class="admin-card p-5">
            <h3 class="font-heading font-bold">Akses Cepat</h3>
            <div class="mt-4 grid gap-2">
                @foreach ([
                    ['admin.posts.create', 'Tulis artikel baru', 'document-text'],
                    ['admin.portfolios.create', 'Tambah portofolio', 'briefcase'],
                    ['admin.appearance.edit', 'Ubah tampilan & warna', 'paint-brush'],
                    ['admin.settings.edit', 'Kontak & SEO', 'cog'],
                ] as [$route, $label, $icon])
                    <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-primary hover:text-secondary">
                        <x-icon :name="$icon" class="h-5 w-5 text-primary" /> {{ $label }}
                        <x-icon name="chevron-right" class="ml-auto h-4 w-4 text-slate-400" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
