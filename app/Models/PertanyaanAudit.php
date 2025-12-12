<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PertanyaanAudit extends Model
{
    use HasFactory;

    protected $table = 'pertanyaan_audit';

    protected $fillable = [
        'program_audit_id',
        'pertanyaan',
        'target',
        'catatan',
        'status'
    ];

    protected $casts = [
        'target' => 'integer',
        'status' => 'string'
    ];

    // Relasi ke ProgramAudit
    public function programAudit()
    {
        return $this->belongsTo(ProgramAudit::class);
    }

    // Relasi ke JawabanAssessment
    public function jawabanAssessments()
    {
        return $this->hasMany(JawabanAssessment::class);
    }

    // Relasi ke VerifikasiAudit melalui JawabanAssessment
    public function verifikasiAudits()
    {
        return $this->hasManyThrough(
            VerifikasiAudit::class,
            JawabanAssessment::class,
            'pertanyaan_audit_id',
            'jawaban_assessment_id'
        );
    }
}
