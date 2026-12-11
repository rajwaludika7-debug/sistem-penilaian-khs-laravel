<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@siakad.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $dosenUser = User::updateOrCreate(
            ['email' => 'dosen@siakad.com'],
            [
                'name' => 'Jaka Sutresna, S.Kom., M.Kom.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
            ]
        );

        $mhsUser = User::updateOrCreate(
            ['email' => 'mahasiswa@siakad.com'],
            [
                'name' => 'Rajwa Ludika',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        Dosen::updateOrCreate(
            ['user_id' => $dosenUser->id],
            [
                'nidn' => '0412088801',
                'nama_dosen' => 'Jaka Sutresna, S.Kom., M.Kom.',
                'no_telepon' => '081234567890',
            ]
        );

        Mahasiswa::updateOrCreate(
            ['user_id' => $mhsUser->id],
            [
                'nim' => '231011403590',
                'nama_mahasiswa' => 'Rajwa Ludika',
                'kelas' => '07TPLP001',
                'angkatan' => 2023,
                'alamat' => 'Tangerang Selatan',
            ]
        );

        TahunAkademik::updateOrCreate(
            ['tahun_ajar' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true]
        );
    }
}