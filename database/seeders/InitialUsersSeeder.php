<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InitialUsersSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $now = Carbon::now();

        // Admin user (stored in users table)
        DB::table('users')->insert([
            'name'       => 'Admin User',
            'email'      => 'admin@example.com',
            'username'   => 'admin@example.com',
            'password'   => 'AdminPass123!', // plain text to match current controller logic; consider hashing
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Sample students (also in users table)
        DB::table('users')->insert([
            [
                'name'       => 'Student One',
                'email'      => 'student1@example.com',
                'username'   => '2023-01-0001',
                'password'   => 'StudentPass123!',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Student Two',
                'email'      => 'student2@example.com',
                'username'   => '2023-01-0002',
                'password'   => 'StudentPass123!',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Student Three',
                'email'      => 'student3@example.com',
                'username'   => '2023-01-0003',
                'password'   => 'StudentPass123!',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
