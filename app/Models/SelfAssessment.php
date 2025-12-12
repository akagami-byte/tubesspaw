<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelfAssessment extends Model
{
    use HasFactory;

    protected $table = 'self_assessment';

    protected $fillable = [
        'jadwal_audit_id',
        'asesi_id',
        'status',
        'catatan',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relasi ke JadwalAudit
    public function jadwalAudit()
    {
        return $this->belongsTo(JadwalAudit::class);
    }

    // Relasi ke User (Asesi)
    public function asesi()
    {
        return $this->belongsTo(User::class, 'asesi_id');
    }

    // Relasi ke JawabanAssessment
    public function jawabanAssessments()
    {
        return $this->hasMany(JawabanAssessment::class);
    }

    // Relasi ke VerifikasiAudit
    public function verifikasiAudits()
    {
        return $this->hasManyThrough(
            VerifikasiAudit::class,
            JawabanAssessment::class,
            'self_assessment_id',
            'jawaban_assessment_id'
        );
    }

    // Scope untuk mendapatkan self assessment berdasarkan status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Cek apakah self assessment sudah submitted
    public function isSubmitted()
    {
        return $this->status === 'submitted' && $this->submitted_at !== null;
    }
}
