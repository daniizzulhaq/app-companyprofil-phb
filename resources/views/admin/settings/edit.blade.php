@extends('layouts.admin')
@section('title', 'Pengaturan Umum')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <x-admin.card title="Identitas Perusahaan">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="company_name" label="Nama perusahaan" :value="setting('company_name')" required maxlength="100" />
                <x-admin.input name="company_name_zh" label="Nama Mandarin" :value="setting('company_name_zh')" maxlength="50" />
            </div>
            <x-admin.translatable name="tagline" label="Tagline" maxlength="150" />
            <x-admin.translatable name="company_description" label="Deskripsi singkat (footer & SEO)" type="textarea" :rows="3" maxlength="500" />
            <div class="grid gap-6 lg:grid-cols-2">
                <x-admin.image name="logo" label="Logo" :current="setting('logo') ? media_url(setting('logo')) : logo_url()" removable="remove_logo" aspect="aspect-square"
                               help="PNG transparan disarankan (maks. 2 MB). Jika kosong, memakai public/images/logo.png." :max-kb="2048" />
                <x-admin.image name="favicon" label="Favicon" :current="setting('favicon') ? media_url(setting('favicon')) : null" removable="remove_favicon" aspect="aspect-square"
                               accept=".ico,image/png,image/jpeg,image/webp" help="ICO/PNG persegi, mis. 512×512 (maks. 512 KB). Jika kosong, memakai logo." :max-kb="512" />
            </div>
        </x-admin.card>

        <x-admin.card title="Kontak">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="email" type="email" label="Email" :value="setting('email')" />
                <x-admin.input name="whatsapp" label="Nomor WhatsApp" :value="setting('whatsapp')" help="Format 62812xxxx atau 0812xxxx. Dipakai semua tombol WhatsApp." />
                <x-admin.input name="phone" label="Nomor telepon (tampilan)" :value="setting('phone')" placeholder="+62 812-3456-7890" />
                <x-admin.input name="address" label="Alamat" :value="setting('address')" />
            </div>
            <x-admin.translatable name="office_hours" label="Jam operasional" maxlength="150" />
            <x-admin.textarea name="maps_embed" label="Embed Google Maps (opsional)" :value="setting('maps_embed')" :rows="2"
                              help="Tempel link atau kode <iframe> dari Google Maps → Bagikan → Sematkan peta. Kosongkan untuk menyembunyikan peta." />
        </x-admin.card>

        <x-admin.card title="Media Sosial" description="Kosongkan yang tidak dipakai.">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (config('site.socials') as $key => $label)
                    <x-admin.input :name="'social_'.$key" :label="$label" type="url" :value="setting('social_'.$key)" placeholder="https://" />
                @endforeach
            </div>
        </x-admin.card>

        <x-admin.card title="SEO & Analytics">
            <x-admin.translatable name="meta_title" label="Meta title" maxlength="70" help="Ideal 50–60 karakter." />
            <x-admin.translatable name="meta_description" label="Meta description" type="textarea" :rows="2" maxlength="170" help="Ideal 140–160 karakter." />
            <x-admin.input name="ga_id" label="Google Analytics ID" :value="setting('ga_id')" placeholder="G-XXXXXXXXXX" class="sm:max-w-xs" />
        </x-admin.card>

        <x-admin.form-actions label="Simpan Pengaturan" />
    </form>
@endsection
