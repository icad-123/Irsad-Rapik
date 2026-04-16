<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Siswa Users
        $siswaUsers = [
            [
                'name' => 'Ahmad Rizki',
                'username' => 'ahmad123',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'username' => 'siti123',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
            ],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi123',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
            ],
        ];

        foreach ($siswaUsers as $siswa) {
            User::create($siswa);
        }
    }
}
