<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Client changes of December 2026 (Admin → Settings): the clinic address starts with "Arogya Mantra Clinic", and the
 * opening hours are filled in. Changes the address only while it still holds the known old text and the hours only
 * while they are empty, so it never overwrites staff edits and is safe to run on the live site.
 */
class ClinicAddressAndHoursSeeder extends Seeder
{
    public const OLD_ADDRESS = 'City Center, 501, opposite Vaibhav Complex, Hadapsar, Pune, Maharashtra 411028';

    public const OPENING_HOURS = "Doctor’s Appointments: 11 AM – 1 PM & 5 PM – 7 PM\nHair-Related Services: 11 AM – 7 PM\nSunday: Closed";

    public function run(): void
    {
        $address = Setting::where('key', 'address_line')->first();
        if ($address && trim((string) $address->value) === self::OLD_ADDRESS) {
            $address->update(['value' => 'Arogya Mantra Clinic, '.self::OLD_ADDRESS]);
        }

        $hours = Setting::where('key', 'opening_hours')->first();
        if ($hours && blank($hours->value)) {
            $hours->update(['value' => self::OPENING_HOURS, 'is_pending' => false]);
        }
    }
}
