<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data inti aplikasi (wajib ada)
        $this->call([
            AdminUserSeeder::class,
            AcademicSettingSeeder::class,
        ]);

        // Data pengujian / demo (bisa di-comment jika butuh database bersih)
        $this->call([
            PresensiTestDataSeeder::class,
            GradingDemoSeeder::class,
        ]);
    }
}