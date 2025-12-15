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
            // Normalize data
            $ketuaId = (int) $data['ketua_id'];
            $anggotaIds = $data['anggota_ids'] ?? [];
            if (!is_array($anggotaIds)) {
                $anggotaIds = [];
            }
            $anggotaIds = array_map('intval', $anggotaIds);

            // Get program audit untuk unit_kerja
            $programAudit = \App\Models\ProgramAudit::findOrFail($data['program_audit_id']);

            // 1. Create jadwal audit
            $jadwal = JadwalAudit::create([
                'program_audit_id' => $data['program_audit_id'],
                'created_by' => auth()->id(),
                'waktu_pelaksanaan' => $data['waktu_pelaksanaan'],
                'unit_kerja' => $programAudit->unit_kerja ?? null, // Unit kerja mengikuti program logic
                'deskripsi' => $data['deskripsi'] ?? null,
                'status' => $data['status'] ?? 'draft'
            ]);

            // 2. Attach ketua tim
            $jadwal->asesors()->attach($ketuaId, ['posisi' => 'ketua']);

            // 3. Attach anggota tim (jika ada)
            if (!empty($anggotaIds)) {
                $anggotaData = [];
                foreach ($anggotaIds as $anggotaId) {
                    if ($anggotaId != $ketuaId) {
                        $anggotaData[$anggotaId] = ['posisi' => 'anggota'];
                    }
                }
                
                if (!empty($anggotaData)) {
                    $jadwal->asesors()->attach($anggotaData);
                }
            }

            // 4. GENERATE SELF ASSESSMENT untuk Asesi
            // Ambil semua Asesi yang unit_kerjanya SAMA dengan Program Audit
            if ($programAudit->unit_kerja) {
                $targetUnit = trim($programAudit->unit_kerja);
                $asesis = User::where('role', 'Asesi')
                              ->where(function($q) use ($targetUnit) {
                                  $q->where('unit_kerja', $targetUnit)
                                    ->orWhere('unit_kerja', 'LIKE', $targetUnit);
                              })
                              ->get();

                foreach ($asesis as $asesi) {
                    \App\Models\SelfAssessment::firstOrCreate([
                        'jadwal_audit_id' => $jadwal->id,
                        'asesi_id' => $asesi->id
                    ], [
                        'status' => 'draft'
                    ]);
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