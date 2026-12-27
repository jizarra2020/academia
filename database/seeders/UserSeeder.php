<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');
        $now = Carbon::now();

        // Super Admin
        $super = User::firstOrCreate(
            ['email' => 'super@elitmaster.com'],
            [
                'name' => 'Super Admin',
                'password' => $password,
                'email_verified_at' => $now,
            ]
        );
        $super->assignRole('super-admin');

        // Admin (Ayudante)
        $admin = User::firstOrCreate(
            ['email' => 'admin@elitmaster.com'],
            [
                'name' => 'Admin User',
                'password' => $password,
                'email_verified_at' => $now,
            ]
        );
        $admin->assignRole('admin');

        // Partner (Instructor)
        $partner = User::firstOrCreate(
            ['email' => 'partner@elitmaster.com'],
            [
                'name' => 'Partner User',
                'password' => $password,
                'email_verified_at' => $now,
            ]
        );
        $partner->assignRole('partner');

        // Student
        $student = User::firstOrCreate(
            ['email' => 'student@elitmaster.com'],
            [
                'name' => 'Student User',
                'password' => $password,
                'email_verified_at' => $now,
            ]
        );
        $student->assignRole('student');
    }
}
