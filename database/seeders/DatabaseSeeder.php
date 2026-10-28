<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin PPDB',
                'phone' => null,
                'role' => 'admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ],
        );

        $year = \App\Models\AcademicYear::firstOrCreate(
            ['year_name' => now()->year.'/'.(now()->year + 1)],
            ['is_active' => true],
        );

        \App\Models\RegistrationBatch::firstOrCreate(
            ['academic_year_id' => $year->id, 'batch_name' => 'Gelombang 1'],
            [
                'quota_tka' => 30,
                'quota_tkb' => 30,
                'form_fee' => 100000,
                're_registration_fee' => 1500000,
                'entrance_fee' => 1000000,
                'uniform_fee' => 250000,
                'book_fee' => 0,
                'first_month_spp_fee' => 250000,
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'is_active' => true,
            ],
        );
    }
}
