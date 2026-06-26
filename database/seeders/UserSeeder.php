<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'virgona@bbws.com'],
            [
                'name' => 'Virgona',
                'password' => Hash::make('supan1'),
                'role' => 'admin',
                'jabatan' => 'Administrator',
                'no_telepon' => '088261110513',
            ]
        );

        // Pimpinan
        User::updateOrCreate(
            ['email' => 'anthoni@bbws.com'],
            [
                'name' => 'Anthoni',
                'password' => Hash::make('supan1'),
                'role' => 'pimpinan',
                'jabatan' => 'Kepala Divisi Sungai dan Pantai 1',
                'no_telepon' => '081234567891',
            ]
        );

        // Petugas 1
        User::updateOrCreate(
            ['email' => 'alfin@bbws.com'],
            [
                'name' => 'Alfin',
                'password' => Hash::make('supan1'),
                'role' => 'petugas',
                'jabatan' => 'Petugas Lapangan',
                'no_telepon' => '081234567892',
            ]
        );

        // Petugas 2
        User::updateOrCreate(
            ['email' => 'johannes@bbws.com'],
            [
                'name' => 'Johannes',
                'password' => Hash::make('supan1'),
                'role' => 'petugas',
                'jabatan' => 'Petugas Lapangan',
                'no_telepon' => '081234567893',
            ]
        );
    }
}