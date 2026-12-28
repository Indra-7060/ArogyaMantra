<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\GalleryItem;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Replaces stock photographs with the client's own clinic and product photos wherever a fitting one exists.
 * A photo is changed only while the item still shows the stock photo named here, so staff uploads are never
 * replaced and the seeder is safe to run on the live site. Nothing is deleted: superseded gallery items are unpublished.
 */
class RealClinicPhotosSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: string}> content key => [stock photo, client photo] */
    public const CONTENT = [
        'about.image' => ['herbal-preparation', 'hair-oil-batch'],
        'contact.image' => ['appointment-calm', 'clinic-waiting-area'],
        'home.contact.image' => ['appointment-calm', 'clinic-waiting-area'],
        'home.panchakarma.image' => ['panchakarma-shirodhara', 'clinic-shirodhara-room'],
        'panchakarma.image' => ['therapy-room', 'clinic-therapy-room'],
        'home.skinergy.image' => ['skin-facial-treatment', 'clinic-skinergy-room'],
        'skinergy.image' => ['skin-equipment', 'clinic-skinergy-room'],
        'home.hair_regain.image_2' => ['hair-salon-styling', 'clinic-hair-regain-station'],
    ];

    /** @var array<string, array{0: string, 1: string}> service slug => [stock photo, client photo] */
    public const SERVICES = [
        'snehan' => ['gallery-herbal-oils', 'abhyanga-oil-batch'],
        'swedan' => ['therapy-room', 'clinic-therapy-room'],
        'shirodhara' => ['panchakarma-shirodhara', 'clinic-shirodhara-room'],
        'digestive-conditions' => ['ayurveda-digestive-spices', 'chyawanprash'],
        'skin-rejuvenation' => ['skin-facial-treatment', 'chandan-facepack'],
        'skin-brightening' => ['skin-ubtan-turmeric', 'sugandhi-utane'],
        'hair-fall' => ['hair-fall-comb', 'keshya-tail-wood'],
        'hair-loss' => ['hair-restoration-consult', 'clinic-hair-regain-station'],
    ];

    /** Stock photos that filled the gallery before the client's photos arrived. */
    public const GALLERY_STOCK = [
        'therapy-room', 'clinic-interior', 'gallery-ayurvedic-spa', 'gallery-herbal-oils', 'ayurveda-herbs', 'gallery-herbal-tea',
        'skin-facial-treatment', 'skin-natural-care', 'hair-wig-collection', 'hair-salon-styling', 'hair-mens-styling', 'hair-scalp-care',
    ];

    public function run(): void
    {
        foreach (self::CONTENT as $key => [$stock, $real]) {
            ContentBlock::where('key', $key)->where('value', $this->stock($stock))->first()
                ?->update(['value' => $this->real($real), 'is_demo_image' => false]);
        }

        // Still stock photos, but better ones: an Indian bride and groom, and a yoga photo the Weight Loss card does not repeat.
        foreach (['program.bride-and-bridegroom.image' => ['skin-ubtan-turmeric', 'program-bride-groom'], 'home.yoga.image' => ['yoga-practice', 'yoga-meditation']] as $key => [$old, $new]) {
            ContentBlock::where('key', $key)->where('value', $this->stock($old))->first()?->update(['value' => $this->stock($new)]);
        }

        foreach (self::SERVICES as $slug => [$stock, $real]) {
            Service::where('slug', $slug)->where('image', $this->stock($stock))->first()
                ?->forceFill(['image' => $this->real($real), 'is_demo_image' => false])->save();
        }

        BlogPost::where('featured_image', $this->stock('hair-wig-collection'))->get()
            ->each(fn (BlogPost $post) => $post->forceFill(['featured_image' => $this->real('clinic-hair-regain-station'), 'is_demo_image' => false])->save());

        // The two specialised rooms move to their own gallery tabs, which then hold only client photos.
        foreach (['clinic-skinergy-room' => 'skinergy', 'clinic-hair-regain-station' => 'hair-regain'] as $photo => $category) {
            GalleryItem::where('image', $this->real($photo))->where('category', 'clinic')->update(['category' => $category]);
        }

        GalleryItem::where('is_demo_image', true)->whereIn('image', array_map($this->stock(...), self::GALLERY_STOCK))->update(['is_published' => false]);
    }

    private function stock(string $name): string
    {
        return "images/demo/{$name}.webp";
    }

    private function real(string $name): string
    {
        return "images/optimized/{$name}.webp";
    }
}
