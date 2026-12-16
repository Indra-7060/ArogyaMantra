<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DemoTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            ['Sample Patient A', 'Neha Kulkarni', 'Hadapsar, Pune', 'Panchakarma', 'It was my first Panchakarma visit, and I had plenty of questions. Dr. Maisekar walked me through the session and explained how to prepare for it.'],
            ['Sample Patient B', 'Rohan Deshmukh', 'Pune', 'Hair Regain', 'I wanted a hair patch that matched my usual haircut. The team helped me compare shades in natural light and showed me how to care for it at home.'],
            ['Sample Patient C', 'Aditi Joshi', 'Pune', 'Yoga Therapy', 'I was nervous about keeping up in a yoga class. The instructor showed me a gentler version of each pose and helped me put together a short morning routine.'],
        ];

        foreach ($reviews as $order => [$placeholder, $name, $location, $service, $content]) {
            $review = Testimonial::where('is_sample', true)
                ->where('is_approved', false)
                ->where('name', $placeholder)
                ->where('content', 'like', 'SAMPLE — replace with genuine%')
                ->first();

            if ($review) {
                $review->update(compact('name', 'content'));

                continue;
            }

            Testimonial::firstOrCreate(
                ['name' => $name, 'is_sample' => true],
                compact('location', 'service', 'content') + ['is_approved' => false, 'sort_order' => $order],
            );
        }
    }
}
