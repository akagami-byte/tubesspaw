<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalAudit extends Model
{
    use HasFactory;

    protected $table = 'jadwal_audit';

    protected $fillable = [
        'program_audit_id',
        'created_by',
        'unit_kerja',
        'waktu_pelaksanaan',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'waktu_pelaksanaan' => 'datetime',
        'status' => 'string'
    ];

    // Relasi ke ProgramAudit
    public function programAudit()
    {
        return $this->belongsTo(ProgramAudit::class);
    }

    // Relasi ke User (Asesor pembuat)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi Many-to-Many ke User (Asesor)
    public function asesors()
    {
        return $this->belongsToMany(User::class, 'jadwal_audit_asesor')
                    ->withPivot('posisi')
                    ->withTimestamps();
    }

    // Relasi ke SelfAssessment
    public function selfAssessments()
    {
        return $this->hasMany(SelfAssessment::class);
    }

    // Get Ketua Tim
    public function getKetuaTim()
    {
        return $this->asesors()
                    ->wherePivot('posisi', 'ketua')
                    ->first();
    }

    // Get Anggota Tim
    public function getAnggotaTim()
    {
        return $this->asesors()
                    ->wherePivot('posisi', 'anggota')
                    ->get();
    }

    // Get semua asesor dengan posisi
    public function getTimAsesor()
    {
        return $this->asesors()
                    ->get()
                    ->map(function ($asesor) {
                        return [
                            'id' => $asesor->id,
                            'nama' => $asesor->nama,
                            'posisi' => $asesor->pivot->posisi
                        ];
                    });
    }
}
