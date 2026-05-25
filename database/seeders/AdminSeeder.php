<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'image' => 'default.png', // এডমিনের ডিফল্ট ইমেজ
            'password' => Hash::make('password123'), // লারাভেল লগইন সিস্টেমের জন্য হ্যাশ মাস্ট লাগবে
        ]);
    }
}