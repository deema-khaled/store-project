<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * حساب تجريبي للوحة التحكم:
     *   البريد: admin@store.test
     *   كلمة المرور: Stored6a271d4!
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@store.test'],
            ['name' => 'Admin', 'password' => Hash::make('Stored6a271d4!')]
        );
    }
}
