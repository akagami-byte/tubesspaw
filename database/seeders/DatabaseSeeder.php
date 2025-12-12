<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat test users
        // Asesor 1
        User::create([
            'nama' => 'Asesor Audit 1',
            'username' => 'asesor1',
            'password' => bcrypt('password123'),
            'npp' => '001',
            'unit_kerja' => 'IT',
            'role' => 'Asesor'
        ]);

        // Asesor 2
        User::create([
            'nama' => 'Asesor Audit 2',
            'username' => 'asesor2',
            'password' => bcrypt('password123'),
            'npp' => '002',
            'unit_kerja' => 'IT',
            'role' => 'Asesor'
        ]);

        // Asesi 1
        User::create([
            'nama' => 'Asesi Test 1',
            'username' => 'asesi1',
            'password' => bcrypt('password123'),
            'npp' => '101',
            'unit_kerja' => 'HR',
            'role' => 'Asesi'
        ]);

        // Asesi 2
        User::create([
            'nama' => 'Asesi Test 2',
            'username' => 'asesi2',
            'password' => bcrypt('password123'),
            'npp' => '102',
            'unit_kerja' => 'Finance',
            'role' => 'Asesi'
        ]);

        // Admin/Ketua
        User::create([
            'nama' => 'Admin',
            'username' => 'admin',
            'password' => bcrypt('password123'),
            'npp' => '999',
            'unit_kerja' => 'Management',
            'role' => 'Admin'
        ]);
    }
}
