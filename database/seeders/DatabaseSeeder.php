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
            'unit_kerja' => 'Kantor Pusat Jakarta',
            'role' => 'Asesor'
        ]);

        // Asesor 2
        User::create([
            'nama' => 'Asesor Audit 2',
            'username' => 'asesor2',
            'password' => bcrypt('password123'),
            'npp' => '002',
            'unit_kerja' => 'Kantor Pusat Jakarta',
            'role' => 'Asesor'
        ]);
        // Asesor 3
        User::create([
            'nama' => 'Asesor Audit 3',
            'username' => 'asesor3',
            'password' => bcrypt('password123'),
            'npp' => '003',
            'unit_kerja' => 'Kantor Pusat Jakarta',
            'role' => 'Asesor'
        ]);
        // Asesor 4
        User::create([
            'nama' => 'Asesor Audit 4',
            'username' => 'asesor4',
            'password' => bcrypt('password123'),
            'npp' => '004',
            'unit_kerja' => 'Kantor Pusat Jakarta',
            'role' => 'Asesor'
        ]);
        // Asesor 5
        User::create([
            'nama' => 'Asesor Audit 5',
            'username' => 'asesor5',
            'password' => bcrypt('password123'),
            'npp' => '005',
            'unit_kerja' => 'Kantor Pusat Jakarta',
            'role' => 'Asesor'
        ]);

        $this->call([
            // UserSeeder::class, // Jika ada
            PertanyaanAuditSeeder::class,
        ]);

        // Asesi 1
        User::create([
            'nama' => 'Asesi 1',
            'username' => 'asesi1',
            'password' => bcrypt('password123'),
            'npp' => '101',
            'unit_kerja' => 'Kantor Cabang Bandung',
            'role' => 'Asesi'
        ]);

        // Asesi 2
        User::create([
            'nama' => 'Asesi 2',
            'username' => 'asesi2',
            'password' => bcrypt('password123'),
            'npp' => '102',
            'unit_kerja' => 'Kantor Wilayah Karanganyar',
            'role' => 'Asesi'
        ]);
        // Asesi 3
        User::create([
            'nama' => 'Asesi Test 3',
            'username' => 'asesi3',
            'password' => bcrypt('password123'),
            'npp' => '103',
            'unit_kerja' => 'Kantor Wilayah Madiun',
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
