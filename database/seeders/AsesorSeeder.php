<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AsesorSeeder extends Seeder
{
    public function run(): void
    {
        $asesors = [
            ['Nana', 'nana', 'npp001', 'IT Department'],
            ['Ajeng', 'ajeng', 'npp002', 'HR Department'],
            ['Laras', 'laras', 'npp003', 'Finance'],
            ['Doni', 'doni', 'npp004', 'Operations'],
            ['Hendra', 'hendra', 'npp005', 'Marketing'],
            ['Siti', 'siti', 'npp006', 'Sales'],
            ['Lala', 'lala', 'npp007', 'Customer Service'],
            ['Hanum', 'hanum', 'npp008', 'Quality Control'],
            ['Budi', 'budi', 'npp009', 'Production'],
            ['Hani', 'hani', 'npp010', 'Logistics'],
            ['Farah', 'farah', 'npp011', 'Procurement'],
            ['Dono', 'dono', 'npp012', 'Maintenance'],
            ['Gani', 'gani', 'npp013', 'Engineering'],
            ['Chandra', 'chandra', 'npp014', 'R&D'],
            ['Hikmal', 'hikmal', 'npp015', 'Legal'],
            ['Faisal', 'faisal', 'npp016', 'Compliance'],
        ];

        foreach ($asesors as $asesor) {
            User::create([
                'nama' => $asesor[0],
                'username' => $asesor[1],
                'password' => Hash::make('password123'),
                'npp' => $asesor[2],
                'unit_kerja' => $asesor[3],
                'role' => 'Asesor'
            ]);
        }

        // Buat 1 user admin
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('asesor123'),
            'npp' => 'asesor001',
            'unit_kerja' => 'Administration',
            'role' => 'Asesor'
        ]);
    }
}