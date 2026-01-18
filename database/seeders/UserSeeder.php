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
        /// 1. Akun Admin
    User::create([
        'name' => 'Admin Semira',
        'email' => 'admin@semira.com',
        'password' => Hash::make('admin'),
        'role' => 'admin',
        'phone' => '081234567890',
        'address' => 'Kantor Pusat Semira, Jl. Semangka No. 123, Waluhjangan, Indonesia',
    ]);

    // 2. Akun User Biasa (Untuk tes belanja)
    User::create([
        'name' => 'Pelanggan Setia',
        'email' => 'customer@gmail.com',
        'password' => Hash::make('customer'),
        'role' => 'customer',
        'phone' => '089876543210',
        'address' => 'Jl. Pelanggan No. 456, Sukamaju, Indonesia',
    ]);
    }
}
