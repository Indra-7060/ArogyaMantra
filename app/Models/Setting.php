<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'group', 'label', 'type', 'value', 'is_pending'];

    protected function casts(): array
    {
        return ['is_pending' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::memo()->forget('settings'));
        static::deleted(fn () => Cache::memo()->forget('settings'));
    }

    /**
     * All settings by key. A page asks for these hundreds of times, so they are read from the cache once per request (memo).
     *
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::memo()->rememberForever('settings', fn () => static::pluck('value', 'key')->all());
    }
}
