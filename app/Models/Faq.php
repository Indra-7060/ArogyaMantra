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
        'program-bride-and-bridegroom' => 'Bride & Bridegroom Program', 'program-womens-health' => "Women's Health Program", 'program-weight-loss' => 'Weight Loss Program'];

    public static function for(string $section)
    {
        return static::where('section', $section)->where('is_published', true)->orderBy('sort_order')->get();
    }
}
