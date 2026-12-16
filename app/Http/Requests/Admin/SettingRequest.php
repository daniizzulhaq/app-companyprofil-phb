<?php

namespace App\Http\Requests\Admin;

class SettingRequest extends AdminFormRequest
{
    protected array $booleanFields = ['remove_logo', 'remove_favicon'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        // Terima kode <iframe> utuh dari Google Maps, ambil src-nya saja.
        $maps = trim((string) $this->input('maps_embed'));
        if (preg_match('/src=["\']([^"\']+)["\']/i', $maps, $m)) {
            $maps = html_entity_decode($m[1]);
        }

        $this->merge([
            'maps_embed' => $maps ?: null,
            'whatsapp' => $this->input('whatsapp') ? wa_number($this->input('whatsapp')) : null,
            'ga_id' => $this->input('ga_id') ? strtoupper(trim($this->input('ga_id'))) : null,
        ]);
    }

    public function rules(): array
    {
        $socials = collect(array_keys(config('site.socials')))
            ->mapWithKeys(fn ($s) => ["social_{$s}" => ['nullable', 'url:http,https', 'max:255']])
            ->all();

        return [
            'company_name' => ['required', 'string', 'max:100'],
            'company_name_zh' => ['nullable', 'string', 'max:50'],
            ...$this->localized('tagline', ['string', 'max:150']),
            ...$this->localized('company_description', ['string', 'max:500']),
            'email' => ['nullable', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'regex:/^[1-9][0-9]{7,15}$/'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:300'],
            ...$this->localized('office_hours', ['string', 'max:150']),
            'maps_embed' => ['nullable', 'string', 'max:2000', 'regex:#^https://(www\.)?(google\.[a-z.]+/maps|maps\.google\.[a-z.]+/)#i'],
            ...$socials,
            ...$this->localized('meta_title', ['string', 'max:70']),
            ...$this->localized('meta_description', ['string', 'max:170']),
            'ga_id' => ['nullable', 'string', 'regex:/^(G|UA|GT|AW)-[A-Z0-9-]{4,20}$/'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,webp', 'max:512'],
            'remove_logo' => ['boolean'],
            'remove_favicon' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 6281234567890 atau 081234567890.',
            'maps_embed.regex' => 'Gunakan link/kode embed dari Google Maps (menu Bagikan → Sematkan peta).',
            'ga_id.regex' => 'Format Google Analytics ID tidak valid. Contoh: G-XXXXXXXXXX.',
        ];
    }
}
