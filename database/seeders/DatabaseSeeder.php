<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            ['name' => 'Hardware', 'slug' => 'hardware', 'description' => 'Masalah perangkat keras'],
            ['name' => 'Software', 'slug' => 'software', 'description' => 'Masalah aplikasi dan sistem operasi'],
            ['name' => 'Jaringan', 'slug' => 'jaringan', 'description' => 'Masalah koneksi internet dan jaringan'],
            ['name' => 'Email', 'slug' => 'email', 'description' => 'Masalah email dan komunikasi'],
            ['name' => 'Printer', 'slug' => 'printer', 'description' => 'Masalah printer dan scanning'],
            ['name' => 'Akses & Password', 'slug' => 'akses-password', 'description' => 'Masalah login dan reset password'],
            ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah lainnya'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Admin
        User::create([
            'name' => 'Admin System',
            'email' => 'admin@company.com',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'department' => 'IT Department',
            'phone' => '08123456789',
        ]);

        // IT Support
        User::create([
            'name' => 'Budi IT Support',
            'email' => 'budi@company.com',
            'password' => Hash::make('password'),
            'role' => UserRole::IT_SUPPORT,
            'department' => 'IT Department',
            'phone' => '08123456790',
        ]);

        User::create([
            'name' => 'Siti IT Support',
            'email' => 'siti@company.com',
            'password' => Hash::make('password'),
            'role' => UserRole::IT_SUPPORT,
            'department' => 'IT Department',
            'phone' => '08123456791',
        ]);

        // Regular Users
        User::create([
            'name' => 'Andi Karyawan',
            'email' => 'andi@company.com',
            'password' => Hash::make('password'),
            'role' => UserRole::USER,
            'department' => 'Finance',
            'phone' => '08123456792',
        ]);

        User::create([
            'name' => 'Dewi Karyawan',
            'email' => 'dewi@company.com',
            'password' => Hash::make('password'),
            'role' => UserRole::USER,
            'department' => 'HR',
            'phone' => '08123456793',
        ]);
    }
}