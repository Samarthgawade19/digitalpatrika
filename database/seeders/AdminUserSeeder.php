<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Creates the initial administrator from ADMIN_* environment variables.
 * No credentials are hardcoded. In production ADMIN_PASSWORD is mandatory;
 * elsewhere a random password is generated and printed once.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower((string) config('nimantran.admin.email'));
        $password = config('nimantran.admin.password');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin {$email} already exists — skipped.");

            return;
        }

        if (! $password) {
            if (app()->isProduction()) {
                throw new RuntimeException('Set ADMIN_PASSWORD in .env before seeding production.');
            }
            $password = Str::password(16);
            $this->command?->warn("ADMIN_PASSWORD not set. Generated password for {$email}: {$password}");
        }

        $admin = new User([
            'name' => config('nimantran.admin.name', 'Administrator'),
            'email' => $email,
            'password' => $password,
            'locale' => 'mr',
        ]);
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->save();

        $this->command?->info("Admin user created: {$email}");
    }
}
