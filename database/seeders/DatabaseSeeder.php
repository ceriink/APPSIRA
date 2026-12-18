<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::create([
            'kk_number' => '3302000000000100',
            'address' => 'Jl. Merdeka No. 5, RT 01/RW 01',
        ]);
        $budi = Resident::create([
            'family_id' => $family->id,
            'nik' => '3302000000000002',
            'name' => 'Budi Santoso',
        ]);
        $siti = Resident::create([
            'family_id' => $family->id,
            'nik' => '3302000000000003',
            'name' => 'Siti Aminah',
        ]);

        // 1. Akun Admin / Pengurus RT
        User::create([
            'nik' => '3302000000000001',
            'name' => 'Bapak RT (Admin)',
            'email' => 'admin@sira.com',
            'password' => Hash::make('password123'), // Password default
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 1, RT 01/RW 01',
            'role' => 'admin',
            'is_verified' => true,
        ]);

        // 2. Akun Warga Terverifikasi
        User::create([
            'nik' => '3302000000000002',
            'resident_id' => $budi->id,
            'name' => 'Budi Santoso',
            'email' => 'budi@sira.com',
            'password' => Hash::make('password123'),
            'phone' => '089876543210',
            'address' => 'Jl. Merdeka No. 5, RT 01/RW 01',
            'role' => 'warga',
            'is_verified' => true,
        ]);

        // 3. Akun Warga Belum Diverifikasi (Menunggu ACC)
        User::create([
            'nik' => '3302000000000003',
            'resident_id' => $siti->id,
            'name' => 'Siti Aminah',
            'email' => 'siti@sira.com',
            'password' => Hash::make('password123'),
            'phone' => '085612345678',
            'address' => 'Jl. Merdeka No. 10, RT 01/RW 01',
            'role' => 'warga',
            'is_verified' => false,
        ]);
    }
}
