<?php

use App\Models\ContentBlock;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    /** Read a website setting (cached). */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            $v = Setting::allCached()[$key] ?? null;
        } catch (Throwable) {
            $v = null;
        }

        return ($v === null || $v === '') ? $default : $v;
    }
}

if (! function_exists('content')) {
    /** Read an admin-editable content block (cached). */
    function content(string $key, mixed $default = ''): mixed
    {
        try {
            $v = ContentBlock::allCached()[$key] ?? null;
        } catch (Throwable) {
            $v = null;
        }

        return ($v === null || $v === '') ? $default : $v;
    }
}

if (! function_exists('content_image_is_demo')) {
    /** True when an image content block holds a temporary demo (stock) photograph. */
    function content_image_is_demo(string $key): bool
    {
        try {
            return in_array($key, ContentBlock::demoImageKeys(), true);
        } catch (Throwable) {
            return false;
        }
    }
}

if (! function_exists('content_html')) {
    /** Content block rendered as paragraphs; HTML is escaped, blank lines become paragraphs. */
    function content_html(string $key, string $default = ''): HtmlString
    {
        return rich_text(content($key, $default));
    }
}

if (! function_exists('rich_text')) {
    /**
     * Safe minimal formatting: escapes HTML, then supports paragraphs (blank line), line breaks,
     * "- " bullet lists, "## " sub headings and **bold**.
     */
    function rich_text(?string $text): HtmlString
    {
        $text = trim((string) $text);
        if ($text === '') {
            return new HtmlString('');
        }
        $out = [];
        foreach (preg_split("/\R{2,}/", $text) as $block) {
            $lines = preg_split("/\R/", trim($block));
            $esc = fn ($s) => preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', e($s));
            if (collect($lines)->every(fn ($l) => str_starts_with(ltrim($l), '- '))) {
                $out[] = '<ul>'.collect($lines)->map(fn ($l) => '<li>'.$esc(substr(ltrim($l), 2)).'</li>')->implode('').'</ul>';
            } elseif (str_starts_with($block, '## ')) {
                $out[] = '<h3>'.$esc(substr($lines[0], 3)).'</h3>'.(count($lines) > 1 ? '<p>'.collect(array_slice($lines, 1))->map($esc)->implode('<br>').'</p>' : '');
            } else {
                $out[] = '<p>'.collect($lines)->map($esc)->implode('<br>').'</p>';
            }
        }

        return new HtmlString(implode("\n", $out));
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        $amount = (float) $amount;
        $formatted = number_format($amount, fmod($amount, 1.0) == 0.0 ? 0 : 2);

        return '₹'.$formatted;
    }
}

if (! function_exists('media_url')) {
    /** Resolve a stored media path (public disk) or absolute URL. */
    function media_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('media_srcset')) {
    /** Returns a srcset for optimized images that have a "-sm" companion. */
    function media_srcset(?string $path): ?string
    {
        if (! $path || ! str_ends_with($path, '.webp') || str_contains($path, '-sm.webp')) {
            return null;
        }
        $small = substr($path, 0, -5).'-sm.webp';
        if (! Storage::disk('public')->exists($small)) {
            return null;
        }

        // Client photos are processed to 600/1200px wide; demo stock photos to 640/1600px.
        [$sm, $lg] = str_starts_with($path, 'images/demo/') ? [640, 1600] : [600, 1200];

        return media_url($small)." {$sm}w, ".media_url($path)." {$lg}w";
    }
}

if (! function_exists('whatsapp_link')) {
    function whatsapp_link(?string $text = null): ?string
    {
        $n = preg_replace('/\D/', '', (string) setting('whatsapp_number'));
        if (! $n) {
            return null;
        }
        if (strlen($n) === 10) {
            $n = '91'.$n;
        }

        return 'https://wa.me/'.$n.($text ? '?text='.rawurlencode($text) : '');
    }
}
