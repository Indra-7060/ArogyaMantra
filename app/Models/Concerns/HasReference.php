<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Generates a human friendly, unique enquiry reference such as "APT-2612-7KQ4M". */
trait HasReference
{
    public static function bootHasReference(): void
    {
        static::creating(function ($model) {
            if (empty($model->reference)) {
                do {
                    $ref = static::REFERENCE_PREFIX.'-'.now()->format('ym').'-'.strtoupper(Str::random(5));
                } while (static::withTrashed()->where('reference', $ref)->exists());
                $model->reference = $ref;
            }
        });
    }
}
