<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanAssessment extends Model
{
    use HasFactory;

    protected $table = 'jawaban_assessment';

    protected $fillable = [
        'self_assessment_id',
        'pertanyaan_audit_id',
        'realisasi',
        'file_path'
    ];

    protected $casts = [
        'realisasi' => 'string'
    ];

    // Relasi ke SelfAssessment
    public function selfAssessment()
    {
        return $this->belongsTo(SelfAssessment::class);
    }

    // Relasi ke PertanyaanAudit
    public function pertanyaanAudit()
    {
        return $this->belongsTo(PertanyaanAudit::class);
    }

    // Relasi ke VerifikasiAudit
    public function verifikasiAudit()
    {
        return $this->hasOne(VerifikasiAudit::class);
    }

    // Hitung persentase achievement
    // Hitung persentase achievement removed
}
