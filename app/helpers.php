<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /**
     * Ambil nilai setting (cached). Nilai kosong dianggap tidak ada.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('setting_t')) {
    /**
     * Ambil setting sesuai bahasa aktif, fallback ke bahasa default (Indonesia).
     */
    function setting_t(string $key, mixed $default = null): mixed
    {
        $locale = app()->getLocale();
        $fallback = config('site.default_locale', 'id');

        return Setting::get("{$key}_{$locale}") ?? Setting::get("{$key}_{$fallback}", $default);
    }
}

if (! function_exists('setting_json')) {
    function setting_json(string $key, array $default = []): array
    {
        $value = Setting::get($key);
        if (! $value) {
            return $default;
        }
        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : $default;
    }
}

if (! function_exists('setting_lines')) {
    /**
     * Setting multi-baris (per bahasa) dipecah menjadi array.
     */
    function setting_lines(string $key): array
    {
        return lines_to_array((string) setting_t($key, ''));
    }
}

if (! function_exists('lines_to_array')) {
    function lines_to_array(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}

if (! function_exists('media_url')) {
    /**
     * URL file media. Path "images/..." = aset statis di folder public.
     * Path lain = file di disk "public". Jika symlink public/storage tidak ada
     * (umum di cPanel), file dilayani lewat route /media/{path}.
     */
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback ? asset($fallback) : null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        static $symlinked = null;
        $symlinked ??= is_dir(public_path('storage'));

        return $symlinked
            ? asset('storage/'.ltrim($path, '/'))
            : route('media', ['path' => ltrim($path, '/')]);
    }
}

if (! function_exists('logo_url')) {
    function logo_url(): string
    {
        if ($logo = setting('logo')) {
            return media_url($logo);
        }

        return file_exists(public_path('images/logo.png'))
            ? asset('images/logo.png')
            : asset('images/logo.svg');
    }
}

if (! function_exists('favicon_url')) {
    function favicon_url(): string
    {
        return ($favicon = setting('favicon')) ? media_url($favicon) : logo_url();
    }
}

if (! function_exists('wa_number')) {
    /**
     * Normalisasi nomor WhatsApp ke format internasional (62xxxx).
     */
    function wa_number(?string $number = null): string
    {
        $digits = preg_replace('/\D+/', '', $number ?? (string) setting('whatsapp', ''));
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $text = null, ?string $number = null): string
    {
        $url = 'https://wa.me/'.wa_number($number);

        return $text ? $url.'?text='.rawurlencode($text) : $url;
    }
}

if (! function_exists('hex_to_rgb')) {
    /**
     * "#D4A03C" -> "212 160 60" (untuk CSS variable + opacity Tailwind).
     */
    function hex_to_rgb(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            return '0 0 0';
        }

        return implode(' ', array_map('hexdec', str_split($hex, 2)));
    }
}

if (! function_exists('color_shade')) {
    /**
     * Gelapkan (persen negatif) / terangkan (positif) warna hex.
     */
    function color_shade(string $hex, int $percent): string
    {
        [$r, $g, $b] = array_map('intval', explode(' ', hex_to_rgb($hex)));
        $adjust = fn (int $c) => (int) max(0, min(255, $percent < 0
            ? $c * (1 + $percent / 100)
            : $c + (255 - $c) * ($percent / 100)));

        return sprintf('#%02X%02X%02X', $adjust($r), $adjust($g), $adjust($b));
    }
}

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('home_sections')) {
    /**
     * Urutan & visibilitas section beranda: [['key' => 'about', 'visible' => true], ...]
     */
    function home_sections(): array
    {
        $available = array_keys(config('site.sections'));
        $saved = collect(setting_json('home_sections'))
            ->filter(fn ($s) => in_array($s['key'] ?? null, $available, true))
            ->unique('key')
            ->map(fn ($s) => ['key' => $s['key'], 'visible' => (bool) ($s['visible'] ?? true)])
            ->values();

        $missing = collect($available)
            ->diff($saved->pluck('key'))
            ->map(fn ($key) => ['key' => $key, 'visible' => true]);

        return $saved->concat($missing)->values()->all();
    }
}

if (! function_exists('section_visible')) {
    function section_visible(string $key): bool
    {
        return (bool) (collect(home_sections())->firstWhere('key', $key)['visible'] ?? false);
    }
}

if (! function_exists('section_url')) {
    /**
     * Link anchor ke section beranda, bekerja juga dari halaman lain.
     */
    function section_url(string $anchor): string
    {
        return request()->routeIs('home') ? '#'.$anchor : route('home').'#'.$anchor;
    }
}

if (! function_exists('highlight')) {
    /**
     * Teks aman (escaped) dengan *kata* diberi warna aksen. Dipakai untuk judul hero.
     */
    function highlight(?string $text, string $class = 'text-primary'): string
    {
        return preg_replace('/\*(.+?)\*/u', '<span class="'.e($class).'">$1</span>', e((string) $text));
    }
}

if (! function_exists('resolve_link')) {
    /**
     * Link tombol dari admin: kosong / "wa" = WhatsApp, "#anchor" = section beranda, selain itu URL apa adanya.
     */
    function resolve_link(?string $link, ?string $waText = null): string
    {
        $link = trim((string) $link);

        return match (true) {
            $link === '' || strtolower($link) === 'wa' => wa_link($waText),
            str_starts_with($link, '#') => section_url(substr($link, 1)),
            default => $link,
        };
    }
}

if (! function_exists('is_external')) {
    function is_external(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);

        return $host && $host !== request()->getHost();
    }
}
