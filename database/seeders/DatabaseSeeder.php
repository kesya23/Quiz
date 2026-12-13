<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login awal: admin / admin
        User::updateOrCreate(
            ['user_name' => 'admin'],
            ['user_password' => 'admin', 'user_namalengkap' => 'Administrator', 'user_aktif' => 1],
        );

        if (Layanan::count() === 0) {
            Layanan::insert([
                ['lay_jenis' => 'Penjemuran Lantai Jemur', 'lay_harga' => 150],
                ['lay_jenis' => 'Pengeringan Gabah Lembap', 'lay_harga' => 250],
                ['lay_jenis' => 'Pengeringan Mesin Dryer', 'lay_harga' => 350],
                ['lay_jenis' => 'Pengeringan Gabah Basah Panen', 'lay_harga' => 400],
            ]);
        }

        if (Pelanggan::count() === 0) {
            Pelanggan::insert([
                ['pel_nama' => 'Ahmad Fauzi', 'pel_alamat' => 'Jl. Williem Iskandar No. 12, Medan', 'pel_hp' => '081234567890'],
                ['pel_nama' => 'Siti Rahmah', 'pel_alamat' => 'Jl. Gatot Subroto No. 45, Medan', 'pel_hp' => '082198765432'],
            ]);
        }
    }
}
