@extends('layouts.admin')
@section('title', 'Pengaturan Tampilan')

@section('content')
    <form method="POST" action="{{ route('admin.appearance.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid gap-6 xl:grid-cols-2">
            <x-admin.card title="Warna" description="Diterapkan ke seluruh website lewat CSS variables.">
                @foreach (['color_primary' => ['Warna primer (aksen)', '#D4A03C'], 'color_secondary' => ['Warna sekunder (navy)', '#0B2E6F']] as $field => [$label, $default])
                    @php $color = old($field, setting($field, $default)); @endphp
                    <div x-data="{ color: @js($color) }">
                        <label class="admin-label" for="{{ $field }}">{{ $label }}</label>
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="color" class="h-11 w-14 cursor-pointer rounded-lg border border-slate-200 bg-white p-1" aria-label="{{ $label }}">
                            <input type="text" id="{{ $field }}" name="{{ $field }}" x-model="color" maxlength="7" pattern="#[0-9A-Fa-f]{6}" class="admin-input max-w-[9rem] font-mono uppercase">
                            <button type="button" class="text-sm font-medium text-slate-500 hover:text-secondary" @click="color = '{{ $default }}'">Default</button>
                        </div>
                        <x-admin.error :name="$field" />
                    </div>
                @endforeach
            </x-admin.card>

            <x-admin.card title="Font" description="Google Fonts.">
                <x-admin.select name="font_heading" label="Font heading" :options="array_combine($fonts, $fonts)" :value="setting('font_heading', 'Plus Jakarta Sans')" />
                <x-admin.select name="font_body" label="Font body" :options="array_combine($fonts, $fonts)" :value="setting('font_body', 'Inter')" />
            </x-admin.card>
        </div>

        <x-admin.card title="Hero" description="Bagian paling atas beranda.">
            <x-admin.translatable name="hero_title" label="Judul" required maxlength="150" help="Apit kata dengan tanda bintang untuk memberi warna aksen, mis. dengan *Kekuatan AI*." />
            <x-admin.translatable name="hero_subtitle" label="Subjudul" type="textarea" :rows="3" maxlength="400" />
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4 rounded-xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-700">Tombol utama</p>
                    <x-admin.translatable name="hero_cta1_text" label="Teks" maxlength="40" />
                    <x-admin.input name="hero_cta1_link" label="Link" :value="setting('hero_cta1_link')" help="Kosongkan = WhatsApp. Bisa #services, #contact, atau URL lengkap." />
                </div>
                <div class="space-y-4 rounded-xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-700">Tombol kedua</p>
                    <x-admin.translatable name="hero_cta2_text" label="Teks" maxlength="40" />
                    <x-admin.input name="hero_cta2_link" label="Link" :value="setting('hero_cta2_link')" help="Kosongkan = WhatsApp. Bisa #services, #contact, atau URL lengkap." />
                </div>
            </div>
            <x-admin.image name="hero_image" label="Gambar hero" :current="media_url(setting('hero_image'), 'images/hero.svg')" removable="reset_hero_image" aspect="aspect-square"
                           help="Gambar/ilustrasi persegi, latar transparan (PNG/WebP) disarankan. Centang di bawah untuk kembali ke ilustrasi bawaan." />

            @php
                $statRows = old('hero_stats', $stats);
                $blank = ['value' => '', 'label_id' => '', 'label_en' => '', 'label_zh' => ''];
            @endphp
            <div x-data="repeater(@js(array_values($statRows)), @js($blank))">
                <div class="mb-2 flex items-center justify-between">
                    <span class="admin-label !mb-0">Statistik hero (maks. 4)</span>
                    <button type="button" @click="add()" x-show="rows.length < 4" class="inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:underline"><x-icon name="plus" class="h-4 w-4" /> Tambah</button>
                </div>
                <div class="space-y-3">
                    <template x-for="(row, index) in rows" :key="index">
                        <div class="grid items-start gap-2 rounded-xl border border-slate-200 p-3 sm:grid-cols-[7rem_1fr_1fr_1fr_auto]">
                            <input type="text" :name="`hero_stats[${index}][value]`" x-model="row.value" placeholder="500+" maxlength="20" class="admin-input font-semibold">
                            <input type="text" :name="`hero_stats[${index}][label_id]`" x-model="row.label_id" placeholder="Label (ID)" maxlength="40" class="admin-input">
                            <input type="text" :name="`hero_stats[${index}][label_en]`" x-model="row.label_en" placeholder="Label (EN)" maxlength="40" class="admin-input">
                            <input type="text" :name="`hero_stats[${index}][label_zh]`" x-model="row.label_zh" placeholder="标签 (中文)" maxlength="40" class="admin-input">
                            <button type="button" @click="remove(index)" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600" aria-label="Hapus"><x-icon name="trash" class="h-5 w-5" /></button>
                        </div>
                    </template>
                    <p x-show="!rows.length" class="text-sm text-slate-500">Belum ada statistik.</p>
                </div>
            </div>
        </x-admin.card>

        <x-admin.card title="Section Beranda" description="Seret untuk mengubah urutan, klik ikon mata untuk tampil/sembunyi. Hero selalu tampil di atas.">
            <div x-data="sectionSorter">
                <input type="hidden" name="home_sections" x-ref="input" value="{{ json_encode($sections->map(fn ($s) => ['key' => $s['key'], 'visible' => $s['visible']])) }}">
                <ul x-ref="list" class="space-y-2">
                    @foreach ($sections as $item)
                        <li data-key="{{ $item['key'] }}" x-data="{ section: @js($item) }" :data-visible="section.visible"
                            class="flex items-center gap-3 rounded-xl border bg-white px-3 py-2.5 transition" :class="section.visible ? 'border-slate-200' : 'border-dashed border-slate-200 bg-slate-50'">
                            <button type="button" data-handle class="cursor-grab rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 active:cursor-grabbing" aria-label="Geser">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><circle cx="7" cy="5" r="1.4"/><circle cx="13" cy="5" r="1.4"/><circle cx="7" cy="10" r="1.4"/><circle cx="13" cy="10" r="1.4"/><circle cx="7" cy="15" r="1.4"/><circle cx="13" cy="15" r="1.4"/></svg>
                            </button>
                            <span class="flex-1 text-sm font-medium" :class="section.visible ? 'text-ink' : 'text-slate-400 line-through'" x-text="section.label"></span>
                            <button type="button" @click="section.visible = !section.visible" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition"
                                    :class="section.visible ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'">
                                <x-icon name="eye" class="h-4 w-4" x-show="section.visible" />
                                <x-icon name="eye-slash" class="h-4 w-4" x-show="!section.visible" />
                                <span x-text="section.visible ? 'Tampil' : 'Tersembunyi'"></span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-admin.card>

        <x-admin.card title="Section CTA" description="Kotak ajakan di bagian bawah beranda.">
            <x-admin.translatable name="cta_title" label="Judul" maxlength="120" />
            <x-admin.translatable name="cta_subtitle" label="Subjudul" type="textarea" :rows="2" maxlength="300" />
        </x-admin.card>

        <x-admin.form-actions label="Simpan Tampilan" />
    </form>
@endsection
