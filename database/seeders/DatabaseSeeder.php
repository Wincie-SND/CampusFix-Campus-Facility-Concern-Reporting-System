<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('email', [
            'student1@campusfix.test',
            'student2@campusfix.test',
            'student3@campusfix.test',
            'guest@campusfix.test',
        ])->delete();

        User::updateOrCreate(
            ['email' => env('CAMPUSFIX_ADMIN_EMAIL', 'campusfixws@gmail.com')],
            [
                'name' => 'CampusFix Administrator',
                'password' => env('CAMPUSFIX_ADMIN_PASSWORD', 'CampusFix123!'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ],
        );

        $accounts = [
            ['name' => 'CampusFix Faculty', 'email' => 'eladnivek106@gmail.com', 'role' => 'faculty', 'password' => 'FacultyFix123!'],
            ['name' => 'CampusFix Staff', 'email' => 'staff@campusfix.test', 'role' => 'staff', 'password' => 'StaffFix123!'],
        ];

        foreach ($accounts as $account) {
            $role = $account['role'] ?? 'student';

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'] ?? 'StudentFix123!',
                    'role' => $role,
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
