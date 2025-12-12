# ⚡ QUICK REFERENCE - IMPLEMENTASI CEPAT

**Gunakan dokumen ini sebagai quick lookup ketika implementasi**

---

## 🚀 START HERE

### File yang HARUS Dibaca (dalam urutan):
1. **EXECUTIVE_SUMMARY.md** ← Mulai dari sini (5 min read)
2. **ANALISIS_MASALAH_DAN_SOLUSI.md** ← Untuk detail (15 min read)
3. **ACTION_PLAN_IMPLEMENTASI.md** ← Copy kode dari sini
4. **IMPLEMENTASI_CHECKLIST.md** ← Track progress
5. **FILE_INVENTORY.md** ← Cek yang harus dibuat

---

## 📋 QUICK CHECKLIST: YANG HARUS DILAKUKAN

```bash
# ===========================================
# FASE 1: DATABASE RESTRUCTURING (1-2 jam)
# ===========================================

# 1. Buat 5 migrations
php artisan make:migration create_pertanyaan_audit_table
php artisan make:migration create_self_assessments_table
php artisan make:migration create_jawaban_assessments_table
php artisan make:migration create_verifikasi_assessments_table
php artisan make:migration drop_verifikasi_audit_table

# 2. Copy kode migration dari ACTION_PLAN_IMPLEMENTASI.md ke:
#    - database/migrations/XXXX_create_pertanyaan_audit_table.php
#    - database/migrations/XXXX_create_self_assessments_table.php
#    - database/migrations/XXXX_create_jawaban_assessments_table.php
#    - database/migrations/XXXX_create_verifikasi_assessments_table.php
#    - database/migrations/XXXX_drop_verifikasi_audit_table.php

# 3. Run migrations
php artisan migrate

# ===========================================
# FASE 2: MODELS CREATION (1-2 jam)
# ===========================================

# 4. Buat 4 models baru
php artisan make:model PertanyaanAudit
php artisan make:model SelfAssessment
php artisan make:model JawabanAssessment
php artisan make:model VerifikasiAssessment

# 5. Copy kode model dari ACTION_PLAN_IMPLEMENTASI.md ke:
#    - app/Models/PertanyaanAudit.php
#    - app/Models/SelfAssessment.php
#    - app/Models/JawabanAssessment.php
#    - app/Models/VerifikasiAssessment.php

# 6. Update existing models (lihat ACTION_PLAN_IMPLEMENTASI.md):
#    - app/Models/User.php (tambah 3 relasi)
#    - app/Models/ProgramAudit.php (tambah 1 relasi)
#    - app/Models/JadwalAudit.php (tambah 1 relasi)

# ===========================================
# FASE 3: CONTROLLERS & FORM REQUESTS (1-2 jam)
# ===========================================

# 7. Buat 3 controllers baru
php artisan make:controller PertanyaanController --resource
php artisan make:controller SelfAssessmentController --resource
php artisan make:controller VerifikasiController --resource

# 8. Copy kode controller (akan dibuat di ACTION_PLAN_IMPLEMENTASI part 2)

# 9. Buat 6 form requests
php artisan make:request StorePertanyaanRequest
php artisan make:request UpdatePertanyaanRequest
php artisan make:request StoreSelfAssessmentRequest
php artisan make:request UpdateSelfAssessmentRequest
php artisan make:request StoreVerifikasiAssessmentRequest
php artisan make:request UpdateVerifikasiAssessmentRequest

# 10. Copy kode form request dari ACTION_PLAN_IMPLEMENTASI.md

# ===========================================
# FASE 4: ROUTES UPDATE (30 min)
# ===========================================

# 11. Update routes/web.php (lihat contoh di bawah)

# ===========================================
# FASE 5: VIEWS CREATION (2-3 jam)
# ===========================================

# 12. Buat folder views
mkdir resources/views/pertanyaan
mkdir resources/views/self-assessment
mkdir resources/views/verifikasi

# 13. Create view files (akan dibuat template di dokumentasi)

# ===========================================
# FASE 6: TESTING & VALIDATION (1-2 jam)
# ===========================================

# 14. Test alur lengkap dari pertanyaan sampai verifikasi
# 15. Verify data integrity (FK constraints)
# 16. Test authorization checks
```

---

## 🔑 KEY RELATIONSHIPS (Copy untuk reference)

```php
// USER
- belongsToMany(JadwalAudit) via jadwal_audit_asesor
- hasMany(PertanyaanAudit, 'asesor_id')
- hasMany(SelfAssessment, 'asesi_id')
- hasMany(VerifikasiAssessment, 'asesor_id')

// PROGRAM AUDIT
- belongsTo(User, 'asesor_id') [implied, buat relasi]
- hasMany(JadwalAudit)
- hasMany(PertanyaanAudit, 'pertanyaans')

// JADWAL AUDIT
- belongsTo(ProgramAudit)
- belongsToMany(User) via jadwal_audit_asesor
- hasMany(SelfAssessment)

// PERTANYAAN AUDIT
- belongsTo(ProgramAudit)
- belongsTo(User, 'asesor_id')
- hasMany(JawabanAssessment)

// SELF ASSESSMENT
- belongsTo(JadwalAudit)
- belongsTo(User, 'asesi_id')
- hasMany(JawabanAssessment)

// JAWABAN ASSESSMENT
- belongsTo(SelfAssessment)
- belongsTo(PertanyaanAudit, 'pertanyaan_id')
- hasOne(VerifikasiAssessment)

// VERIFIKASI ASSESSMENT
- belongsTo(JawabanAssessment)
- belongsTo(User, 'asesor_id')
- belongsTo(JadwalAudit)
```

---

## 🛣️ ROUTES TEMPLATE (Copy ke routes/web.php)

```php
// ============================================
// PERTANYAAN ROUTES (Protected)
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::prefix('/pertanyaan')->name('pertanyaan.')->group(function () {
        Route::get('/', [PertanyaanController::class, 'index'])->name('index');
        Route::get('/create', [PertanyaanController::class, 'create'])->name('create');
        Route::post('/', [PertanyaanController::class, 'store'])->name('store');
        Route::get('/{pertanyaan}', [PertanyaanController::class, 'show'])->name('show');
        Route::get('/{pertanyaan}/edit', [PertanyaanController::class, 'edit'])->name('edit');
        Route::put('/{pertanyaan}', [PertanyaanController::class, 'update'])->name('update');
        Route::delete('/{pertanyaan}', [PertanyaanController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // SELF ASSESSMENT ROUTES (Protected)
    // ============================================
    Route::prefix('/self-assessment')->name('self-assessment.')->group(function () {
        Route::get('/', [SelfAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [SelfAssessmentController::class, 'create'])->name('create');
        Route::post('/', [SelfAssessmentController::class, 'store'])->name('store');
        Route::get('/{self_assessment}', [SelfAssessmentController::class, 'show'])->name('show');
        Route::get('/{self_assessment}/edit', [SelfAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{self_assessment}', [SelfAssessmentController::class, 'update'])->name('update');
        Route::post('/{self_assessment}/submit', [SelfAssessmentController::class, 'submit'])->name('submit');
    });

    // ============================================
    // VERIFIKASI ROUTES (Protected, Asesor only)
    // ============================================
    Route::prefix('/verifikasi')->name('verifikasi.')->group(function () {
        Route::get('/', [VerifikasiController::class, 'index'])->name('index');
        Route::get('/{verifikasi}', [VerifikasiController::class, 'show'])->name('show');
        Route::get('/{jawaban}/verify', [VerifikasiController::class, 'create'])->name('create');
        Route::post('/{jawaban}/verify', [VerifikasiController::class, 'store'])->name('store');
        Route::put('/{verifikasi}', [VerifikasiController::class, 'update'])->name('update');
    });
});
```

---

## 📊 TABLE SCHEMA QUICK REFERENCE

```sql
-- ====== PERTANYAAN AUDIT ======
CREATE TABLE pertanyaan_audit (
    id BIGINT PRIMARY KEY,
    program_audit_id BIGINT (FK → program_audit),
    asesor_id BIGINT (FK → users),
    pertanyaan VARCHAR(500),
    deskripsi TEXT nullable,
    target INTEGER (0-100),
    is_active BOOLEAN default true,
    timestamps
);

-- ====== SELF ASSESSMENTS ======
CREATE TABLE self_assessments (
    id BIGINT PRIMARY KEY,
    jadwal_audit_id BIGINT (FK → jadwal_audit),
    asesi_id BIGINT (FK → users),
    status ENUM('draft', 'submitted', 'verified'),
    submitted_at DATETIME nullable,
    verified_at DATETIME nullable,
    timestamps,
    UNIQUE(jadwal_audit_id, asesi_id)
);

-- ====== JAWABAN ASSESSMENTS ======
CREATE TABLE jawaban_assessments (
    id BIGINT PRIMARY KEY,
    self_assessment_id BIGINT (FK → self_assessments),
    pertanyaan_id BIGINT (FK → pertanyaan_audit),
    realisasi INTEGER (0-100),
    deskripsi TEXT nullable,
    timestamps,
    UNIQUE(self_assessment_id, pertanyaan_id)
);

-- ====== VERIFIKASI ASSESSMENTS ======
CREATE TABLE verifikasi_assessments (
    id BIGINT PRIMARY KEY,
    jawaban_assessment_id BIGINT (FK → jawaban_assessments) UNIQUE,
    asesor_id BIGINT (FK → users),
    jadwal_audit_id BIGINT (FK → jadwal_audit),
    status ENUM('belum', 'lulus', 'tidak'),
    catatan TEXT nullable,
    verified_at DATETIME nullable,
    timestamps
);
```

---

## ⚠️ CRITICAL VALIDATION RULES

```php
// PERTANYAAN
- program_audit_id must exist
- target must be 0-100
- asesor_id must be user creating the program

// SELF ASSESSMENT
- jadwal_audit_id must exist
- asesi_id must be user submitting
- jadwal must be for user's unit_kerja
- status flow: draft → submitted → verified

// JAWABAN ASSESSMENT
- self_assessment_id must exist
- pertanyaan_id must exist
- realisasi must be 0-100
- all questions must be answered before submit

// VERIFIKASI ASSESSMENT
- jawaban_assessment_id must exist
- self_assessment.status must be 'submitted'
- asesor must be in jadwal_audit_asesor
- cannot verify same jawaban twice (unique constraint)
```

---

## 🔐 AUTHORIZATION RULES

```php
// PERTANYAAN
Ability: create → Only Asesor
Ability: update → Only creator
Ability: delete → Only creator

// SELF ASSESSMENT
Ability: create → Only Asesi (role='Asesi')
Ability: update → Only creator + status='draft'
Ability: submit → Only creator + all answered
Ability: view → Only creator or asesor in jadwal

// VERIFIKASI ASSESSMENT
Ability: create/verify → Only Asesor in jadwal
Ability: view → Only Asesor in jadwal or Asesi owner
Ability: update → Only creator (asesor) + not yet verified
```

---

## 🧪 TESTING CHECKLIST

```bash
# Test 1: Database
php artisan tinker
>>> DB::table('pertanyaan_audit')->count()  // Should be 0 initially

# Test 2: Models
>>> $pertanyaan = Pertanyaan::first()
>>> $pertanyaan->programAudit  // Should work
>>> $pertanyaan->asesor  // Should work

# Test 3: Alur Lengkap
1. Asesor login → Create Program
2. Asesor → Create Pertanyaan with target
3. Asesor → Create Jadwal Audit
4. Asesi login → See Self Assessment form
5. Asesi → Input jawaban
6. Asesi → Submit (status='submitted')
7. Asesor → Verify jawaban
8. Check: Verifikasi punya relasi ke jawaban & asesor

# Test 4: Authorization
- Asesor A cannot create pertanyaan untuk program Asesor B
- Asesi A cannot edit setelah submit
- Asesor tidak di jadwal tidak bisa verify
```

---

## 🔗 IMPORTANT DATES IN MIGRATIONS

```php
// In migration, use these timestamps:
$table->timestamps();  // created_at, updated_at

// For tracking important events:
$table->dateTime('submitted_at')->nullable();  // When asesi submit
$table->dateTime('verified_at')->nullable();    // When asesor verify

// This allows:
$verified = $verifikasi->verified_at ? true : false;
$daysToReview = $selfAssessment->submitted_at->diffInDays();
```

---

## 🐛 COMMON MISTAKES TO AVOID

```
❌ WRONG: Storing target/realisasi as hardcoded values
✅ RIGHT: Store only references (FK) to source data

❌ WRONG: Allowing verifikasi creation without submitted status
✅ RIGHT: Validate self_assessment->status = 'submitted'

❌ WRONG: String columns for foreign keys
✅ RIGHT: Use foreignId() for proper constraints

❌ WRONG: No timestamps for tracking status changes
✅ RIGHT: Add submitted_at, verified_at columns

❌ WRONG: Multiple verifikasi untuk same jawaban
✅ RIGHT: Add unique constraint on jawaban_assessment_id

❌ WRONG: No authorization checks in controller
✅ RIGHT: Validate user.role and ownership
```

---

## 📞 QUICK HELP

**Masalah:** Migration error
**Solusi:** 
```bash
php artisan migrate:refresh  # Reset semua
php artisan migrate           # Ulang dari awal
```

**Masalah:** Model relationship not working
**Solusi:** Check di ACTION_PLAN_IMPLEMENTASI.md - pastikan FK name benar

**Masalah:** Controller not found
**Solusi:** Pastikan namespace di top file: `namespace App\Http\Controllers;`

**Masalah:** Route tidak responsive
**Solusi:** `php artisan route:cache` jika perlu cache, atau restart server

---

## ✅ SUCCESS CHECKLIST

```
□ Semua 5 migrations berjalan tanpa error
□ Database punya 7 tabel (4 lama + 4 baru - 1 yang dihapus)
□ Semua Models punya relasi yang benar
□ Route /pertanyaan, /self-assessment, /verifikasi accessible
□ CANNOT create verifikasi tanpa jawaban submitted
□ Persentase dihitung otomatis
□ Authorization berfungsi
□ Status flow berjalan: draft → submitted → verified
□ Test data dapat di-seed dan ditampilkan dengan benar
```

---

**Waktu Estimasi Total:** 6-8 jam  
**Kesulitan:** Medium (jelas arahnya, tinggal execute)  
**Status:** 🟢 SIAP UNTUK MULAI

Good luck! 🚀

