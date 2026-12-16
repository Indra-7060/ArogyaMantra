<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Shared helpers for admin controllers (uploads, slugs, cache). */
abstract class AdminController extends Controller
{
    /** Validation rule for a single optional image upload. */
    protected const IMAGE_RULES = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    protected const SLUG_RULES = ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];

    /** Stores an uploaded file under images/uploads/{dir} on the public disk and returns its path. */
    protected function storeUpload(UploadedFile $file, string $dir): string
    {
        return $file->store('images/uploads/'.trim($dir, '/'), 'public');
    }

    /**
     * Handles a "replace image" field: stores the new upload (deleting the old uploaded file),
     * removes it when $remove is true, or keeps the current path.
     */
    protected function replaceUpload(?UploadedFile $file, ?string $current, string $dir, bool $remove = false): ?string
    {
        if ($file) {
            $this->deleteUpload($current);

            return $this->storeUpload($file, $dir);
        }
        if ($remove) {
            $this->deleteUpload($current);

            return null;
        }

        return $current;
    }

    /** Deletes a file only when it was uploaded through the admin (never seeded/original assets). */
    protected function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/uploads/') && ! str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Values accepted by the "Image" list filter (demo stock photo / client photo / no image). */
    public const IMAGE_FILTERS = ['demo' => 'Demo images', 'client' => 'Client photos', 'none' => 'No image'];

    /**
     * Resolves the is_demo_image flag after an image field was handled.
     * A new upload or a removed image is never a demo image; otherwise the explicit
     * "This is a temporary demo image" checkbox wins when it was on the form, else the flag is kept.
     */
    protected function demoFlag(Request $request, bool $current, bool $uploaded, bool $removed = false, string $field = 'is_demo_image'): bool
    {
        if ($uploaded || $removed) {
            return false;
        }

        return $request->has($field) ? $request->boolean($field) : $current;
    }

    /** Applies the "Image" list filter (?image=demo|client|none) to a query on the given image column. */
    protected function imageFilter(Builder $query, ?string $filter, string $column = 'image'): Builder
    {
        $hasImage = fn ($q) => $q->whereNotNull($column)->where($column, '!=', '');

        return match ($filter) {
            'demo' => $query->where($hasImage)->where('is_demo_image', true),
            'client' => $query->where($hasImage)->where('is_demo_image', false),
            'none' => $query->where(fn ($q) => $q->whereNull($column)->orWhere($column, '')),
            default => $query,
        };
    }

    /** Builds a unique slug for the model class, from the given slug or (if blank) the source text. */
    protected function uniqueSlug(string $modelClass, ?string $slug, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $source) ?: Str::lower(Str::random(8));
        $base = Str::limit($base, 240, '');
        $candidate = $base;
        $i = 2;
        while ($this->slugExists($modelClass, $candidate, $ignoreId)) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }

    private function slugExists(string $modelClass, string $slug, ?int $ignoreId): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)
            ? $modelClass::withTrashed()
            : $modelClass::query();

        return $query->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists();
    }

    protected function clearSitemap(): void
    {
        Cache::forget('sitemap.xml');
    }

    /** Escapes a value so spreadsheet apps never evaluate it as a formula. */
    protected function csvSafe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
