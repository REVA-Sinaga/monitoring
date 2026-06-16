<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Virgona', 'virgona@bbws.com', 'admin', 'Administrator'],
            ['Anthoni', 'anthoni@bbws.com', 'pimpinan', 'Kepala Divisi'],
            ['Alfin', 'alfin@bbws.com', 'petugas', 'Petugas Lapangan'],
            ['Johannes', 'johannes@bbws.com', 'petugas', 'Petugas Lapangan'],
        ] as [$name, $email, $role, $jabatan]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'supan1',
                'role' => $role,
                'jabatan' => $jabatan,
            ]);
        }
    }
}
