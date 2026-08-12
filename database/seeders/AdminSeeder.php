<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin bawaan untuk login pertama kali.
        // PENTING: segera ganti password ini setelah login pertama di lingkungan produksi.
        Admin::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('torakur123')]
        );
    }
}
