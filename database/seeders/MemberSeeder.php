<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@email.com',
                'phone' => '555-0123',
                'address' => '123 Main St, Anytown, USA',
                'member_number' => 'M001',
                'birth_date' => '1985-06-15',
                'status' => 'active',
                'membership_date' => '2024-01-15',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@email.com',
                'phone' => '555-0124',
                'address' => '456 Oak Ave, Anytown, USA',
                'member_number' => 'M002',
                'birth_date' => '1990-03-22',
                'status' => 'active',
                'membership_date' => '2024-02-20',
            ],
            [
                'name' => 'Michael Davis',
                'email' => 'michael.d@email.com',
                'phone' => '555-0125',
                'address' => '789 Pine Rd, Anytown, USA',
                'member_number' => 'M003',
                'birth_date' => '1988-11-08',
                'status' => 'active',
                'membership_date' => '2023-12-10',
            ],
            [
                'name' => 'Emily Wilson',
                'email' => 'emily.w@email.com',
                'phone' => '555-0126',
                'address' => '321 Elm St, Anytown, USA',
                'member_number' => 'M004',
                'birth_date' => '1992-07-30',
                'status' => 'inactive',
                'membership_date' => '2023-08-15',
            ],
            [
                'name' => 'Robert Brown',
                'email' => 'robert.b@email.com',
                'phone' => '555-0127',
                'address' => '654 Maple Dr, Anytown, USA',
                'member_number' => 'M005',
                'birth_date' => '1980-09-12',
                'status' => 'active',
                'membership_date' => '2024-03-05',
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
