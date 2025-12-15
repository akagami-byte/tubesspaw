<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiAudit extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_audit';

    protected $fillable = [
        'program_audit_id',
        'jawaban_assessment_id',
        'verified_by',
        'target',
        'realisasi',
        'status',
        'catatan',
        'verified_at'
    ];

    protected $casts = [
        'target' => 'integer',
        'realisasi' => 'integer',
        'persentase' => 'integer',
        'status' => 'string',
        'verified_at' => 'datetime'
    ];

    // Relasi ke ProgramAudit
    public function programAudit()
    {
        return $this->belongsTo(ProgramAudit::class);
    }

    // Relasi ke JawabanAssessment
    public function jawabanAssessment()
    {
        return $this->belongsTo(JawabanAssessment::class);
    }

    // Relasi ke User (Asesor yang verifikasi)
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Auto-calculate persentase removed because it is a generated column in DB

    // Status label
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'lulus' => 'Lulus',
            'tidak_lulus' => 'Tidak Lulus',
            default => 'Belum Diverifikasi',
        };
    }
}


