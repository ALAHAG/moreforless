<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const CACHE_KEY = 'settings.all';

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return [
            'value' => 'json',
        ];
    }

    protected static function booted(): void
    {
        // Any write invalidates the whole map — it is a single small row set.
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * All settings as a key => value map, cached until a write occurs.
     * Deliberately not named all() — that would shadow Eloquent's own
     * all(), which Filament and the query builder rely on.
     *
     * @return array<string, mixed>
     */
    public static function map(): array
    {
        return Cache::rememberForever(
            self::CACHE_KEY,
            fn () => static::query()->pluck('value', 'key')->all()
        );
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        // Direct array access, NOT data_get(): keys contain literal dots
        // ('contact.email'), which data_get would treat as nested traversal.
        $map = static::map();

        return array_key_exists($key, $map) ? $map[$key] : $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Overwrites existing values. Use for admin saves.
     *
     * @param  array<string, mixed>  $values
     */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::put($key, $value);
        }
    }

    /**
     * Insert only keys that do not exist yet, leaving edited values alone.
     *
     * Seeding runs on every deploy on hosts with an ephemeral filesystem, to
     * restore artwork — so the seeder must never overwrite content an editor
     * has since changed.
     *
     * @param  array<string, mixed>  $values
     */
    public static function putMissing(array $values): void
    {
        $existing = static::query()->pluck('key')->all();

        foreach ($values as $key => $value) {
            if (! in_array($key, $existing, true)) {
                static::put($key, $value);
            }
        }
    }
}
