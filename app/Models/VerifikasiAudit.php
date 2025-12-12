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
        'persentase',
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

    // Auto-calculate persentase before saving
    protected static function booted(): void
    {
        static::saving(function (VerifikasiAudit $model) {
            $model->persentase = $model->target > 0
                ? (int) round(($model->realisasi / max($model->target, 1)) * 100)
                : 0;
        });
    }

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


