<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\UserKhp;
use App\Models\Dokter;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & User Default
        UserKhp::create([
            'username'     => 'admin',
            'password'     => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator KHP Vet',
            'no_hp'        => '081234567890',
            'level'        => 'admin',
        ]);

        UserKhp::create([
            'username'     => 'maharani',
            'password'     => Hash::make('user123'),
            'nama_lengkap' => 'Maharani Putri',
            'no_hp'        => '081298765432',
            'level'        => 'user',
        ]);

        // 2. Data Dokter Dummy (sesuai kolom migration dokter)
        Dokter::create([
            'nama_dokter'   => 'drh. Andi Pratama',
            'spesialis'     => 'Bedah & Penyakit Dalam Hewan Kecil',
            'status_dokter' => 'Ada',
        ]);

        Dokter::create([
            'nama_dokter'   => 'drh. Sinta Dewi',
            'spesialis'     => 'Vaksinasi & Grooming Medis',
            'status_dokter' => 'Ada',
        ]);
    }
}
