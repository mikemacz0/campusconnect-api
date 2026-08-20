<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 *
 * Seeds the database with initial test data for CampusConnect.
 *
 * Run with: php artisan db:seed
 * Or reset and reseed: php artisan migrate:fresh --seed
 *
 * Current seeders (Module 9):
 *   - Test student user accounts
 *
 * Module 10 additions:
 *   - AnnouncementSeeder   — Sample campus announcements
 *   - EventSeeder          — Sample campus events
 *   - ScheduleSeeder       — Sample student schedules
 *   - NotificationSeeder   — Sample notifications
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Test Student Account 1 ────────────────────────────────────────────
        // Use this account for testing in Postman during Module 9
        User::firstOrCreate(
            ['email' => 'student@university.edu'],
            [
                'name'       => 'Juan dela Cruz',
                'email'      => 'student@university.edu',
                'password'   => Hash::make('password123'),
                'student_id' => '2021-00123',
            ]
        );

        // ── Test Student Account 2 ────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'maria@university.edu'],
            [
                'name'       => 'Maria Santos',
                'email'      => 'maria@university.edu',
                'password'   => Hash::make('password123'),
                'student_id' => '2021-00456',
            ]
        );

        // ── Test Admin Account ────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@university.edu'],
            [
                'name'       => 'System Administrator',
                'email'      => 'admin@university.edu',
                'password'   => Hash::make('admin@2025'),
                'student_id' => null,
            ]
        );

        $this->command->info('✅ Test users seeded successfully.');
        $this->command->info('');
        $this->command->info('  📧 student@university.edu  | 🔑 password123');
        $this->command->info('  📧 maria@university.edu    | 🔑 password123');
        $this->command->info('  📧 admin@university.edu    | 🔑 admin@2025');
        $this->command->info('');
        $this->command->info('  Use these credentials in Postman → POST /api/v1/auth/login');
    }
}
