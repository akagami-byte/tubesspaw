<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProgramAudit;
use App\Models\PertanyaanAudit;
use App\Models\User;

class PertanyaanAuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user untuk creator
        $creator = User::first() ?? User::factory()->create();

        $data = [
            [
                'unit_kerja' => 'Kantor Wilayah Madiun',
                'nama_program' => 'Tata Kelola Keamanan Informasi',
                'tahun' => 2025,
                'pertanyaan' => [
                    'Apakah unit kerja memiliki dokumen kebijakan keamanan informasi yang masih berlaku?',
                    'Apakah seluruh pegawai telah memahami dan menandatangani pernyataan kepatuhan kebijakan keamanan informasi?',
                    'Apakah terdapat proses review berkala terhadap kebijakan keamanan informasi?',
                    'Apakah terdapat pencatatan dan pelaporan insiden keamanan informasi selama periode asesmen?',
                    'Apakah unit kerja memiliki mekanisme untuk memastikan kerahasiaan, integritas, dan ketersediaan informasi?'
                ]
            ],
            [
                'unit_kerja' => 'Kantor Wilayah Madiun', // Asumsi dari text yang sama, atau bisa dibuat beda
                'nama_program' => 'Pengelolaan Aset Informasi',
                'tahun' => 2025,
                'pertanyaan' => [
                    'Apakah inventaris aset informasi (hardware/software) telah diperbarui dalam 1 tahun terakhir?',
                    'Apakah setiap aset informasi telah memiliki penanggung jawab (asset owner)?',
                    'Apakah data sensitif telah diklasifikasikan sesuai tingkat kemanan (mis. rahasia, internal, publik)?',
                    'Apakah prosedur pemindahan, penggunaan, dan pemusnahan media penyimpanan telah diterapkan?',
                    'Apakah aset kritikal mendapatkan perlindungan tambahan (misal backup, enkripsi)?'
                ]
            ],
            [
                'unit_kerja' => 'Kantor Cabang Bandung',
                'nama_program' => 'Pengelolaan Layanan TI',
                'tahun' => 2025,
                'pertanyaan' => [
                    'Apakah SLA (Service Level Agreement) layanan TI sudah ditetapkan dan disosialisasikan kepada seluruh pegawai?',
                    'Apakah terdapat pencatatan dan penanganan insiden layanan TI secara teratur?',
                    'Apakah pengguna puas dengan kualitas layanan TI menurut survei internal?',
                    'Apakah layanan TI penting memiliki rencana pemulihan layanan jika terjadi gangguan?',
                    'Apakah proses peningkatan layanan TI dilakukan berdasarkan evaluasi berkala?'
                ]
            ],
            [
                'unit_kerja' => 'Kantor Wilayah Karanganyar',
                'nama_program' => 'Awareness & Pelatihan Keamanan Informasi',
                'tahun' => 2025,
                'pertanyaan' => [
                    'Apakah seluruh pegawai telah mengikuti pelatihan keamanan informasi dalam 1 tahun terakhir?',
                    'Apakah tersedia materi edukasi mengenai phishing, password management, dan kerahasiaan data?',
                    'Apakah terdapat simulasi atau uji coba keamanan (misal simulasi email phishing)?',
                    'Apakah pegawai memahami kewajiban dalam menjaga kerahasiaan data peserta BPJS?',
                    'Apakah pegawai dapat melaporkan potensi insiden keamanan melalui mekanisme yang jelas?'
                ]
            ]
        ];

        foreach ($data as $item) {
            // 1. Buat atau cari Program Audit
            $program = ProgramAudit::create([
                'nama_program' => $item['nama_program'],
                'unit_kerja' => $item['unit_kerja'],
                'tahun' => $item['tahun'],
                'created_by' => $creator->id,
                'status' => 'aktif', // Gunakan status yang valid sesuai Enum
                'deskripsi' => 'Program Audit Otomatis'
            ]);

            // 2. Masukkan Pertanyaan
            foreach ($item['pertanyaan'] as $qText) {
                PertanyaanAudit::create([
                    'program_audit_id' => $program->id,
                    'pertanyaan' => $qText,
                    'target' => '100%',
                    'status' => 'aktif'
                ]);
            }
        }
    }
}
