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
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        if ($this->has('anggota_ids') && is_string($this->anggota_ids)) {
            $anggotaIds = explode(',', $this->anggota_ids);
            // Filter out empty strings just in case "1,2," was sent
            $anggotaIds = array_filter($anggotaIds, fn($value) => !is_null($value) && $value !== '');
            
            $this->merge([
                'anggota_ids' => $anggotaIds
            ]);
        }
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
            // Validasi: ketua tidak boleh ada di anggota
            if ($this->ketua_id && in_array($this->ketua_id, $this->anggota_ids ?? [])) {
                $validator->errors()->add('ketua_id', 'Ketua tim tidak boleh menjadi anggota');
            }

            // Validasi: semua user harus role 'Asesor'
            $userIds = array_merge([$this->ketua_id], $this->anggota_ids ?? []);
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
