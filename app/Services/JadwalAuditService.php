<?php

namespace App\Services;

use App\Models\JadwalAudit;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JadwalAuditService
{
    public function createJadwal(array $data): JadwalAudit
    {
        return DB::transaction(function () use ($data) {
            // 1. Create jadwal audit
            $jadwal = JadwalAudit::create([
                'program_audit_id' => $data['program_audit_id'],
                'waktu_pelaksanaan' => $data['waktu_pelaksanaan']
            ]);

            // 2. Attach ketua tim
            $jadwal->asesors()->attach($data['ketua_id'], ['posisi' => 'ketua']);

            // 3. Attach anggota tim (jika ada)
            if (!empty($data['anggota_ids'])) {
                $anggotaData = [];
                foreach ($data['anggota_ids'] as $anggotaId) {
                    if ($anggotaId != $data['ketua_id']) {
                        $anggotaData[$anggotaId] = ['posisi' => 'anggota'];
                    }
                }
                
                if (!empty($anggotaData)) {
                    $jadwal->asesors()->attach($anggotaData);
                }
            }

            // Load relations
            $jadwal->load(['programAudit', 'asesors']);

            return $jadwal;
        });
    }

    public function getAvailableAsesor($tanggal, $exceptUserId = null, $exceptJadwalId = null): Collection
    {
        $query = User::asesor()
                    ->availableOnDate($tanggal, $exceptJadwalId)
                    ->orderBy('nama');

        if ($exceptUserId) {
            $query->where('id', '!=', $exceptUserId);
        }

        return $query->get(['id', 'nama', 'npp', 'unit_kerja']);
    }
}