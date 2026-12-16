<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Admin default — WAJIB ganti password setelah login pertama (menu Akun).
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@pasukanhb.co.id']);
        $admin->name = 'Administrator';
        $admin->password = Hash::make('password');
        $admin->email_verified_at = now();
        $admin->is_admin = true;
        $admin->save();
    }
}
