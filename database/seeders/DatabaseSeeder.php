<?php

namespace Database\Seeders;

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
        // Akun Staff Demo
        User::updateOrCreate(
            ['email' => 'staff@desa.com'],
            [
                'nik' => '1234567890123456',
                'name' => 'Staff Demo',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        // Akun Warga Demo
        User::updateOrCreate(
            ['email' => 'warga@desa.com'],
            [
                'nik' => '6543210987654321',
                'name' => 'Warga Demo',
                'password' => Hash::make('password'),
                'role' => 'warga',
            ]
        );
    }
}
