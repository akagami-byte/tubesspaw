<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramAudit extends Model
{
    use HasFactory;

    protected $table = 'program_audit';

    protected $fillable = [
        'created_by',
        'nama_program',
        'unit_kerja',
        'tahun',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'tahun' => 'integer',
        'status' => 'string'
    ];

    // Relasi ke User (Asesor pembuat)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke JadwalAudit
    public function jadwalAudits()
    {
        return $this->hasMany(JadwalAudit::class);
    }

    // Relasi ke PertanyaanAudit
    public function pertanyaanAudits()
    {
        return $this->hasMany(PertanyaanAudit::class);
    }

    // Relasi ke VerifikasiAudit
    public function verifikasiAudits()
    {
        return $this->hasMany(VerifikasiAudit::class);
    }
}
