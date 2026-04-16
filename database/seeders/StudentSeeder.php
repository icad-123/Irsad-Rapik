<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'nis' => '2024001',
                'nama' => 'Ahmad Rizki',
                'kelas' => 'XI RPL 1',
                'user_id' => User::where('username', 'ahmad123')->first()->id,
            ],
            [
                'nis' => '2024002',
                'nama' => 'Siti Nurhaliza',
                'kelas' => 'XI RPL 2',
                'user_id' => User::where('username', 'siti123')->first()->id,
            ],
            [
                'nis' => '2024003',
                'nama' => 'Budi Santoso',
                'kelas' => 'XI RPL 3',
                'user_id' => User::where('username', 'budi123')->first()->id,
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
