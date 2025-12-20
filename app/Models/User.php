<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama', 'username', 'password', 'npp', 'unit_kerja', 'role', 'avatar'
    ];

    protected $hidden = ['password', 'remember_token'];

    // Relasi untuk program audit yang dibuat (jika role Asesor)
    public function programAuditsBuat()
    {
        return $this->hasMany(ProgramAudit::class, 'created_by');
    }

    // Relasi untuk jadwal audit yang dibuat (jika role Asesor)
    public function jadwalAuditsBuat()
    {
        return $this->hasMany(JadwalAudit::class, 'created_by');
    }

    // Relasi Many-to-Many ke JadwalAudit (jika di-assign sebagai asesor)
    public function jadwalAudits()
    {
        return $this->belongsToMany(JadwalAudit::class, 'jadwal_audit_asesor')
                    ->withPivot('posisi')
                    ->withTimestamps();
    }

    // Relasi untuk self assessment yang dibuat (jika role Asesi)
    public function selfAssessments()
    {
        return $this->hasMany(SelfAssessment::class, 'asesi_id');
    }

    // Relasi untuk verifikasi yang dilakukan (jika role Asesor)
    public function verifikasiAudits()
    {
        return $this->hasMany(VerifikasiAudit::class, 'verified_by');
    }

    // Scope untuk hanya mengambil asesor
    public function scopeAsesor($query)
    {
        return $query->where('role', 'Asesor');
    }

    // Scope untuk hanya mengambil asesi
    public function scopeAsesi($query)
    {
        return $query->where('role', 'Asesi');
    }

    // Scope untuk user yang belum ditugaskan di tanggal tertentu
    public function scopeAvailableOnDate($query, $tanggal, $exceptJadwalId = null)
    {
        $query->whereDoesntHave('jadwalAudits', function($q) use ($tanggal, $exceptJadwalId) {
            $q->whereDate('waktu_pelaksanaan', $tanggal);
            
            if ($exceptJadwalId) {
                $q->where('jadwal_audit_id', '!=', $exceptJadwalId);
            }
        });
        
        return $query;
    }
}
