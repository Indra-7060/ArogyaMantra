<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Client changes of December 2026 (Admin → Settings): the clinic address starts with "Arogya Mantra Clinic", and the
 * opening hours are filled in. On Sunday only the doctor is closed; hair services are open. Changes the address and the
 * hours only while they still hold the known old text (or the hours are empty), so it never overwrites staff edits and is safe to run on the live site.
 */
class ClinicAddressAndHoursSeeder extends Seeder
{
    public const OLD_ADDRESS = 'City Center, 501, opposite Vaibhav Complex, Hadapsar, Pune, Maharashtra 411028';

    /** The earlier text, which said that the whole clinic is closed on Sunday. */
    public const OLD_OPENING_HOURS = "Doctor’s Appointments: 11 AM – 1 PM & 5 PM – 7 PM\nHair-Related Services: 11 AM – 7 PM\nSunday: Closed";

    public const OPENING_HOURS = "Doctor’s Appointments: 11 AM – 1 PM & 5 PM – 7 PM\nHair-Related Services: 11 AM – 7 PM\nSunday: Doctor closed, hair services open";

    public function run(): void
    {
        $address = Setting::where('key', 'address_line')->first();
        if ($address && trim((string) $address->value) === self::OLD_ADDRESS) {
            $address->update(['value' => 'Arogya Mantra Clinic, '.self::OLD_ADDRESS]);
        }

        $hours = Setting::where('key', 'opening_hours')->first();
        if ($hours && (blank($hours->value) || str_replace("\r\n", "\n", trim($hours->value)) === self::OLD_OPENING_HOURS)) {
            $hours->update(['value' => self::OPENING_HOURS, 'is_pending' => false]);
        }
    }
}
