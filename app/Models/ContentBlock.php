<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContentBlock extends Model
{
    protected $fillable = ['key', 'group', 'label', 'type', 'value', 'is_demo_image', 'is_pending', 'sort_order'];

    protected function casts(): array
    {
        return ['is_pending' => 'boolean', 'is_demo_image' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = function () {
            Cache::memo()->forget('content_blocks');
            Cache::memo()->forget('content_blocks_demo');
        };
        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * All content blocks by key. A page asks for these hundreds of times, so they are read from the cache once per request (memo).
     *
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::memo()->rememberForever('content_blocks', fn () => static::pluck('value', 'key')->all());
    }

    /** Keys of image blocks that currently hold a temporary demo (stock) image. */
    public static function demoImageKeys(): array
    {
        return Cache::memo()->rememberForever('content_blocks_demo', fn () => static::where('type', 'image')->where('is_demo_image', true)->pluck('key')->all());
    }
}
