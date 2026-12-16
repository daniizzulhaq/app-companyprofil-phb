<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class Setting extends Model
{
    public const CACHE_KEY = 'settings.all';

    protected $fillable = ['key', 'value'];

    /** Cache per-request agar tidak bolak-balik ke cache store. */
    protected static ?array $memo = null;

    public static function allCached(): array
    {
        if (static::$memo !== null) {
            return static::$memo;
        }

        try {
            return static::$memo = Cache::rememberForever(
                self::CACHE_KEY,
                fn () => static::query()->pluck('value', 'key')->all()
            );
        } catch (Throwable) {
            // Database belum siap (mis. saat instalasi) — jangan cache kegagalan.
            return [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::allCached()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    /**
     * Simpan banyak setting sekaligus lalu bersihkan cache.
     */
    public static function setMany(array $values): void
    {
        $now = now();
        $rows = collect($values)->map(fn ($value, $key) => [
            'key' => $key,
            'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
            'created_at' => $now,
            'updated_at' => $now,
        ])->values()->all();

        if ($rows) {
            static::upsert($rows, ['key'], ['value', 'updated_at']);
        }

        static::flush();
    }

    public static function flush(): void
    {
        static::$memo = null;
        Cache::forget(self::CACHE_KEY);
    }
}
