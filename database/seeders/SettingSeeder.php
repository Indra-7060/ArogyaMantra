<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // [key, group, label, type, value, pending?]
        $rows = [
            ['site_name', 'general', 'Website name', 'text', "Dr. Maisekar's Arogya Mantra", false],
            ['show_sample_testimonials', 'general', 'Show clearly labelled SAMPLE testimonials while no genuine ones are approved (demo only — switch off before launch)', 'boolean', '1', true],
            ['site_tagline', 'general', 'Tagline', 'text', 'Multispeciality Ayurvedic Clinic, Hadapsar, Pune', false],
            ['clinic_name', 'general', 'Clinic legal name', 'text', "Dr. Maisekar's Arogya Mantra – Multispeciality Clinic", true],

            ['phone', 'contact', 'Phone number', 'text', '+91 95454 53720', true],
            ['phone_alt', 'contact', 'Second phone number', 'text', '+91 70309 13715', false],
            ['whatsapp_number', 'contact', 'WhatsApp number', 'text', '9545453720', true],
            ['email', 'contact', 'Email address', 'email', '', true],
            ['address_line', 'contact', 'Clinic address', 'textarea', 'Hadapsar, Pune, Maharashtra, India', true],
            ['address_locality', 'contact', 'Locality (for SEO)', 'text', 'Hadapsar', false],
            ['address_city', 'contact', 'City', 'text', 'Pune', false],
            ['address_region', 'contact', 'State', 'text', 'Maharashtra', false],
            ['address_postcode', 'contact', 'PIN code', 'text', '', true],
            ['google_maps_url', 'contact', 'Google Maps link', 'url', '', true],
            ['google_maps_embed', 'contact', 'Google Maps embed URL (https://www.google.com/maps/embed?...)', 'url', '', true],
            ['opening_hours', 'contact', 'Opening hours', 'textarea', '', true],
            ['appointment_note', 'contact', 'Appointment availability note', 'textarea', 'Consultations are by appointment. Our team will call you to confirm a suitable date and time.', true],

            ['facebook_url', 'social', 'Facebook URL', 'url', '', true],
            ['instagram_url', 'social', 'Instagram URL', 'url', '', true],
            ['youtube_url', 'social', 'YouTube URL', 'url', '', true],

            ['cod_enabled', 'shop', 'Cash on Delivery enabled', 'boolean', '1', true],
            ['shipping_flat_fee', 'shop', 'Flat shipping fee (₹) — SAMPLE', 'number', '60', true],
            ['free_shipping_threshold', 'shop', 'Free shipping above (₹, 0 = never) — SAMPLE', 'number', '999', true],
            ['order_notification_email', 'shop', 'Email that receives new order/enquiry alerts', 'email', '', true],

            ['meta_description', 'seo', 'Default meta description', 'textarea', "Dr. Maisekar's Arogya Mantra, Hadapsar, Pune — Ayurveda, Panchabhoutik Chikitsa, Panchakarma, Yoga Therapy, Skinergy skin & hair care and Hair Regain wigs and patches, with Ayurvedic products online.", false],
            ['google_site_verification', 'seo', 'Google site verification code', 'text', '', false],
        ];
        foreach ($rows as [$key, $group, $label, $type, $value, $pending]) {
            Setting::updateOrCreate(['key' => $key], compact('group', 'label', 'type', 'value') + ['is_pending' => $pending]);
        }
    }
}
