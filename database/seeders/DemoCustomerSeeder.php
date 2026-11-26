<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo customer for local/staging environments only (never runs in production).
 * Login: demo@digitalnimantran.test / password
 */
class DemoCustomerSeeder extends Seeder
{
    public const EMAIL = 'demo@digitalnimantran.test';

    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        User::firstOrCreate(['email' => self::EMAIL], [
            'name' => 'महेंद्र भुजंग',
            'phone' => '9876543210',
            'password' => 'password',
            'locale' => 'mr',
        ])->forceFill(['email_verified_at' => now()])->save();
    }
}
