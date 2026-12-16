<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@arogyamantra.test');
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            $password = Str::password(16);
            $this->command?->warn("ADMIN_PASSWORD not set in .env — generated a random password for {$email}. Set ADMIN_PASSWORD and re-seed to control it.");
        }
        $admin = User::firstOrNew(['email' => $email]);
        $admin->fill(['name' => 'Site Administrator', 'password' => $password]);
        $admin->forceFill(['role' => 'super_admin', 'is_active' => true, 'email_verified_at' => now()])->save();
    }
}
