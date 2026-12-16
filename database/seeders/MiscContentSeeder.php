<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class MiscContentSeeder extends Seeder
{
    public function run(): void
    {
        // Placeholder testimonials: NOT approved, never shown publicly until replaced with genuine, consented feedback.
        foreach ([
            ['Sample Patient A', 'Hadapsar, Pune', 'Panchakarma', 'SAMPLE — replace with genuine patient feedback received with consent.'],
            ['Sample Patient B', 'Pune', 'Hair Regain', 'SAMPLE — replace with genuine client feedback received with consent.'],
            ['Sample Patient C', 'Pune', 'Yoga Therapy', 'SAMPLE — replace with genuine patient feedback received with consent.'],
        ] as $i => [$name, $loc, $service, $content]) {
            Testimonial::updateOrCreate(['name' => $name], ['location' => $loc, 'service' => $service, 'content' => $content,
                'is_approved' => false, 'is_sample' => true, 'sort_order' => $i]);
        }

        $gallery = [
            ['products', 'Arogya Mantra Abhyanga Tail', 'abhyanga-tail-wood'], ['products', 'Keshya Tail hair oil', 'keshya-tail-box'],
            ['products', 'Amla Murabba', 'amla-murabba-promo'], ['products', 'Handmade natural soaps', 'natural-soaps-colourful'],
            ['products', 'Chyawanprash', 'chyawanprash'], ['products', 'Shikakai Shampoo', 'shikakai-shampoo'],
            ['products', 'Kumkumadi Ayurvedic Cream', 'kumkumadi-cream'], ['products', 'Chandan Facepack', 'chandan-facepack'],
            ['events', 'Festive gift hamper', 'gift-hamper-top'], ['events', 'Festive gift hamper with diya', 'gift-hamper-lit'],
            ['events', 'Arogya Mantra gift kit', 'gift-kit-products'], ['events', 'Festive hamper presentation', 'gift-hamper-table'],
        ];
        foreach ($gallery as $i => [$cat, $title, $slug]) {
            GalleryItem::updateOrCreate(['image' => "images/optimized/{$slug}.webp"], ['title' => $title, 'category' => $cat, 'alt' => $title, 'sort_order' => $i, 'is_published' => true]);
        }

        Banner::updateOrCreate(['placement' => 'shop-top', 'title' => 'Ayurvedic care, prepared by a doctor'], [
            'subtitle' => 'Oils, preparations and skin & hair care from Dr. Maisekar\'s Arogya Mantra.',
            'image' => 'images/optimized/amla-murabba-promo.webp', 'button_text' => 'Shop Ayurvedic products', 'button_link' => '/shop/collection/ayurvedic', 'is_active' => true,
        ]);
        Banner::updateOrCreate(['placement' => 'home-promo', 'title' => 'Festive gift hampers'], [
            'subtitle' => 'Thoughtfully curated Arogya Mantra hampers for festivals and celebrations. Enquire for details.',
            'image' => 'images/optimized/gift-hamper-top.webp', 'button_text' => 'Enquire now', 'button_link' => '/contact?subject=Gift%20hamper%20enquiry', 'is_active' => true,
        ]);
    }
}
