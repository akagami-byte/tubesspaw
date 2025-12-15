<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreJadwalAuditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'Asesor';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'program_audit_id' => 'required|exists:program_audit,id',
            'waktu_pelaksanaan' => 'required|date_format:Y-m-d\TH:i',
            'ketua_id' => 'required|exists:users,id',
            'anggota_ids' => 'nullable|array',
            'anggota_ids.*' => 'exists:users,id'
        ];
    }

    public function messages()
    {
        return [
            'program_audit_id.required' => 'Unit kerja harus dipilih',
            'waktu_pelaksanaan.required' => 'Tanggal pelaksanaan harus diisi',
            'ketua_id.required' => 'Ketua tim asesor harus dipilih',
            'ketua_id.exists' => 'Ketua tim tidak valid',
            'anggota_ids.*.exists' => 'Anggota tim tidak valid'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Normalize anggota_ids to array of integers
            $anggotaIds = $this->anggota_ids ?? [];
            if (!is_array($anggotaIds)) {
                $anggotaIds = [];
            }
            $anggotaIds = array_map('intval', $anggotaIds);
            $ketuaId = (int) $this->ketua_id;

            // Validasi: ketua tidak boleh ada di anggota
            if ($ketuaId && in_array($ketuaId, $anggotaIds, true)) {
                $validator->errors()->add('ketua_id', 'Ketua tim tidak boleh menjadi anggota');
            }

            // Validasi: semua user harus role 'Asesor'
            $userIds = array_merge([$ketuaId], $anggotaIds);
            $users = User::whereIn('id', $userIds)->get();
            
            foreach ($users as $user) {
                if ($user->role !== 'Asesor') {
                    $validator->errors()->add('asesor', "User {$user->nama} bukan asesor");
                    break;
                }
            }

            // Validasi: asesor tidak double booking di tanggal yang sama
            // Gunakan transaction-safe check dengan pessimistic locking potential
            $tanggal = date('Y-m-d', strtotime($this->waktu_pelaksanaan));
            
            $conflicts = User::whereIn('id', $userIds)
                ->whereHas('jadwalAudits', function($q) use ($tanggal) {
                    $q->whereDate('waktu_pelaksanaan', $tanggal);
                })->get();

            if ($conflicts->count() > 0) {
                $names = $conflicts->pluck('nama')->implode(', ');
                $validator->errors()->add('asesor', 
                    "Asesor {$names} sudah memiliki jadwal pada tanggal {$tanggal}"
                );
            }
        });
    }
}
