<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['section', 'question', 'answer', 'sort_order', 'is_published', 'is_sample'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_sample' => 'boolean'];
    }

    public const SECTIONS = ['general' => 'General', 'panchakarma' => 'Panchakarma', 'panchabhoutik' => 'Panchabhoutik Chikitsa', 'yoga' => 'Yoga Therapy',
        'skinergy' => 'Skinergy', 'hair-regain' => 'Hair Regain', 'shop' => 'Shop & Orders',
        'hair-regain-patches' => 'Hair Regain — Patches page', 'hair-regain-bonding' => 'Hair Regain — Bonding & Clipping page',
        'hair-regain-extensions' => 'Hair Regain — Extensions page', 'hair-regain-loss' => 'Hair Regain — Hair Loss page',
        'program-bride-and-bridegroom' => 'Bride & Bridegroom Program', 'program-womens-health' => 'Menopausal Woman Support', 'program-weight-loss' => 'Weight Loss Program'];

    /**
     * Every place a question can be shown, including each treatment page.
     *
     * @return array<string, string>
     */
    public static function sections(): array
    {
        return self::SECTIONS + Service::orderBy('name')->get()
            ->mapWithKeys(fn (Service $service): array => [$service->faqSection() => "Treatment: {$service->name} ({$service->section_label})"])->all();
    }

    public static function for(string $section)
    {
        return static::where('section', $section)->where('is_published', true)->orderBy('sort_order')->get();
    }
}
