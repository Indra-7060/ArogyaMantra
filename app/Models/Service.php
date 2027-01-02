<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    public const SECTIONS = [
        'panchabhoutik' => 'Panchabhoutik Chikitsa', 'panchakarma' => 'Panchakarma Therapy', 'yoga' => 'Yoga Therapy Batch',
        'skin' => 'Skinergy — Skin Treatment', 'skin-hair' => 'Skinergy — Hair Treatment', 'facility' => 'Skinergy — Advanced Facility',
        'hair-regain-concern' => 'Hair Regain — Concern', 'hair-regain-service' => 'Hair Regain — Service', 'hair-regain-product' => 'Hair Regain — Solution',
    ];

    protected $fillable = ['section', 'name', 'slug', 'short_description', 'description', 'helpful_for', 'image', 'is_demo_image', 'icon',
        'sort_order', 'is_published', 'needs_review', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'needs_review' => 'boolean', 'is_demo_image' => 'boolean'];
    }

    public function scopeSection($q, string|array $section)
    {
        return $q->whereIn('section', (array) $section)->where('is_published', true)->orderBy('sort_order');
    }

    /** Shop products linked to this treatment (published ones only). */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->published()->orderBy('sort_order');
    }

    /** Where this treatment's own questions are kept (faqs.section). Uses the id, so renaming the treatment keeps them. */
    public function faqSection(): string
    {
        return "service-{$this->id}";
    }

    /** Which department's visit steps (content blocks "{prefix}.step.N") describe a visit for this treatment. */
    public function visitStepsPrefix(): string
    {
        return match (true) {
            in_array($this->section, ['panchakarma', 'panchabhoutik', 'yoga']) => $this->section,
            in_array($this->section, ['hair-regain-concern', 'hair-regain-service']) => 'hair_regain',
            $this->section === 'skin-hair' => 'skinergy_hair',
            default => 'skinergy',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return media_url($this->image);
    }

    public function getSectionLabelAttribute(): string
    {
        return self::SECTIONS[$this->section] ?? $this->section;
    }

    /** Which public landing page this service belongs to. */
    public function getParentLinkAttribute(): array
    {
        return match ($this->section) {
            'panchakarma' => ['Panchakarma', route('treatments.panchakarma')],
            'panchabhoutik' => ['Panchabhoutik Chikitsa', route('treatments.panchabhoutik')],
            'yoga' => ['Yoga Therapy', route('treatments.yoga')],
            'skin' => ['Skin Treatments', route('skinergy.page', 'skin-treatments')],
            'skin-hair' => ['Hair Treatments', route('skinergy.page', 'hair-treatments')],
            'facility' => ['Advanced Facilities', route('skinergy.page', 'facilities')],
            default => ['Hair Regain', route('hair-regain.index')],
        };
    }
}
