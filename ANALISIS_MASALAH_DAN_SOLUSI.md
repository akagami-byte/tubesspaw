# 🔍 ANALISIS MENDALAM SISTEM AUDIT - IDENTIFIKASI MASALAH & SOLUSI

**Tanggal Analisis:** 12 Desember 2025  
**Status:** ❌ ALUR TIDAK SESUAI DENGAN REQUIREMENT

---

## 📊 RINGKASAN EKSEKUTIF

Sistem audit yang Anda bangun memiliki **3 masalah kritis** yang menyebabkan alur data tidak sesuai dengan requirement bisnis:

1. **❌ Struktur Migration `verifikasi_audit` SALAH** - Menyimpan data langsung, bukan relasi ke jawaban asesi
2. **❌ Tabel-tabel penting MISSING** - Belum ada: `pertanyaan_audit`, `self_assessment`, `jawaban_assessment`
3. **❌ Alur bisnis BROKEN** - Sistem bisa membuat verifikasi tanpa ada jawaban dari asesi

---

## 🚨 CRITICAL ISSUES YANG HARUS DIPERBAIKI

### ISSUE #1: Verifikasi Audit Tidak Memiliki Foreign Key ke Data Asesi
**File:** `database/migrations/2025_12_11_080452_create_verifikasi_audit.php`  
**Severity:** 🔴 CRITICAL

**Struktur Saat Ini:**
```php
Schema::create('verifikasi_audit', function (Blueprint $table) {
    $table->id();
    $table->string('judul');              // ❌ Tidak ada relasi ke pertanyaan
    $table->string('unit_kerja');         // ❌ String, seharusnya FK ke users
    $table->string('area')->nullable();
    $table->integer('target');            // ❌ Hardcoded, seharusnya dari pertanyaan_audit
    $table->integer('realisasi');         // ❌ Hardcoded, seharusnya dari jawaban_assessment
    $table->integer('persentase');
    $table->string('status')->default('belum');
    $table->timestamps();
});
```

**Masalah:**
- ❌ Tidak ada FK ke `pertanyaan_audit` (belum ada)
- ❌ Tidak ada FK ke `jawaban_assessment` (belum ada)
- ❌ Tidak ada FK ke `user` (asesor yang verifikasi)
- ❌ Tidak ada FK ke `jadwal_audit`
- ❌ Data `target` dan `realisasi` disimpan langsung, bukan dari tabel lain
- ❌ Tidak bisa track siapa asesi yang menjawab
- ❌ Verifikasi bisa dibuat tanpa ada jawaban dari asesi

**Dampak Bisnis:**
```
Skenario SALAH saat ini:
1. Asesor buat Program Audit ✅
2. Asesor buat Jadwal Audit ✅
3. LANGSUNG Asesor buat Verifikasi (tanpa Asesi isi jawaban!) ❌❌❌
   - Asesi belum tahu ada audit
   - Asesi belum submit jawaban
   - Asesor sudah bisa "verifikasi" apa?!

Seharusnya:
1. Asesor buat Program Audit ✅
2. Asesor buat Pertanyaan (dengan TARGET) ✅
3. Asesor buat Jadwal Audit ✅
4. Asesi menerima Jadwal → isi Self Assessment (REALISASI) ✅
5. BARU Asesor bisa Verifikasi (membandingkan TARGET vs REALISASI) ✅
```

---

### ISSUE #2: Tabel Pertanyaan Audit TIDAK ADA
**Severity:** 🔴 CRITICAL

**Yang Seharusnya Ada:**
```php
Schema::create('pertanyaan_audit', function (Blueprint $table) {
    $table->id();
    $table->foreignId('program_audit_id')->constrained()->onDelete('cascade');
    $table->foreignId('asesor_id')->constrained('users')->onDelete('cascade');
    
    // Pertanyaan
    $table->string('pertanyaan');
    $table->text('deskripsi')->nullable();
    
    // TARGET (dari Asesor saat buat pertanyaan)
    $table->integer('target');  // KPI/target yang diharapkan
    
    // Tracking
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

**Mengapa Penting:**
- Target HARUS disimpan saat Asesor membuat pertanyaan
- Setiap pertanyaan punya target yang berbeda
- Ini basis untuk Self Assessment dan Verifikasi

---

### ISSUE #3: Tabel Self Assessment TIDAK ADA
**Severity:** 🔴 CRITICAL

**Yang Seharusnya Ada:**
```php
Schema::create('self_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('jadwal_audit_id')->constrained()->onDelete('cascade');
    $table->foreignId('asesi_id')->constrained('users')->onDelete('cascade');
    
    // Status alur
    $table->enum('status', ['draft', 'submitted', 'verified'])->default('draft');
    
    // Tracking
    $table->dateTime('submitted_at')->nullable();
    $table->dateTime('verified_at')->nullable();
    $table->timestamps();
});
```

**Mengapa Penting:**
- Tracking kapan Asesi mulai dan submit Self Assessment
- Status flow: draft → submitted → verified
- Relasi ke Jadwal Audit (Asesi tahu ada audit untuk unit kerja mereka)

---

### ISSUE #4: Tabel Jawaban Assessment TIDAK ADA
**Severity:** 🔴 CRITICAL

**Yang Seharusnya Ada:**
```php
Schema::create('jawaban_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('self_assessment_id')->constrained()->onDelete('cascade');
    $table->foreignId('pertanyaan_id')->constrained()->onDelete('cascade');
    
    // REALISASI (dari Asesi saat isi Self Assessment)
    $table->integer('realisasi');  // Jawaban/bukti dari Asesi
    $table->text('deskripsi')->nullable();
    
    $table->timestamps();
});
```

**Mengapa Penting:**
- Menyimpan REALISASI per pertanyaan dari Asesi
- Realisasi HARUS disimpan setelah Asesi submit
- Ini basis untuk Verifikasi (membandingkan target vs realisasi)

---

### ISSUE #5: Tabel Verifikasi Seharusnya Relasi Bukan Data Direct
**Severity:** 🔴 CRITICAL

**Yang Seharusnya:**
```php
// Bukan tabel yang menyimpan data, tapi relasi
Schema::create('verifikasi_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('jawaban_assessment_id')->constrained()->onDelete('cascade');
    $table->foreignId('asesor_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('jadwal_audit_id')->constrained()->onDelete('cascade');
    
    // Hasil Verifikasi
    $table->enum('status', ['belum', 'lulus', 'tidak'])->default('belum');
    $table->text('catatan')->nullable();
    
    // Tracking
    $table->dateTime('verified_at')->nullable();
    $table->timestamps();
});
```

**Perbedaan:**
- `verifikasi_audit` (saat ini): Menyimpan data langsung ❌
- `verifikasi_assessments` (seharusnya): Menunjuk ke jawaban yang sudah ada + hasil verifikasi ✅

---

## 📋 DATABASE STRUCTURE - YANG SEHARUSNYA

### Entity Relationship Diagram (Text Format)
```
┌─────────────────┐
│   users         │
│                 │
│ id              │
│ nama            │
│ role            │◄─────────┐
│ unit_kerja      │          │
└─────────────────┘          │
        ▲                     │
        │                     │
   ┌────┴────────┐            │
   │             │            │
   │             ▼            │
   │    ┌──────────────────┐  │
   │    │ program_audit    │  │
   │    │                  │  │
   │    │ id               │  │
   │    │ Standar          │  │
   │    │ Unit Kerja       │  │
   └───►│ asesor_id (FK)   │  │
        └──────────────────┘  │
             │                 │
             │ hasMany         │
             ▼                 │
        ┌──────────────────┐   │
        │pertanyaan_audit  │   │
        │                  │   │
        │ id               │   │
        │ program_id       │───┘
        │ asesor_id (FK)   │
        │ pertanyaan       │
        │ target           │ ◄─── TARGET dari Asesor
        └──────────────────┘
             │
             │ hasMany
             ▼
        ┌──────────────────┐
        │ jadwal_audit     │
        │                  │
        │ id               │
        │ program_id       │
        │ waktu_pelaksanaan│
        └──────────────────┘
             │
             │ hasMany
             ▼
        ┌──────────────────┐
        │jadwal_audit_asesor
        │                  │
        │ id               │
        │ jadwal_id        │
        │ user_id          │
        │ posisi (ketua/   │
        │        anggota)  │
        └──────────────────┘
             │
             │ hasMany
             ▼
        ┌──────────────────┐
        │self_assessments  │
        │                  │
        │ id               │
        │ jadwal_id        │
        │ asesi_id (FK)    │ ◄─── Asesi yang isi
        │ status           │
        │ submitted_at     │
        └──────────────────┘
             │
             │ hasMany
             ▼
        ┌──────────────────┐
        │jawaban_assessments
        │                  │
        │ id               │
        │ self_assess_id   │
        │ pertanyaan_id    │
        │ realisasi        │ ◄─── REALISASI dari Asesi
        │ deskripsi        │
        └──────────────────┘
             │
             │ hasOne
             ▼
        ┌──────────────────────┐
        │verifikasi_assessments│
        │                      │
        │ id                   │
        │ jawaban_id           │
        │ asesor_id (FK)       │
        │ jadwal_audit_id      │
        │ status (belum/lulus/ │
        │         tidak)       │
        │ catatan              │
        │ verified_at          │
        └──────────────────────┘
```

---

## 🔄 ALUR BISNIS YANG BENAR

```
Step 1: ASESOR BUAT PROGRAM AUDIT
├─ Tabel: program_audit (INSERT)
└─ FK: asesor_id (dari users yang role='Asesor')

Step 2: ASESOR BUAT PERTANYAAN (dengan TARGET)
├─ Tabel: pertanyaan_audit (INSERT)
├─ FK: program_audit_id, asesor_id
├─ Column: target ◄─── TARGET DISIMPAN DI SINI
└─ Validasi: Hanya asesor yang buat program ini

Step 3: ASESOR BUAT JADWAL AUDIT
├─ Tabel: jadwal_audit (INSERT)
├─ FK: program_audit_id
├─ Column: waktu_pelaksanaan
└─ Tabel: jadwal_audit_asesor (INSERT)
    ├─ FK: jadwal_audit_id, user_id
    └─ Column: posisi (ketua/anggota)

Step 4: ASESI TERIMA NOTIFIKASI & ISI SELF ASSESSMENT
├─ Check: Apakah ada jadwal_audit untuk unit_kerja asesi? ✅
├─ Tabel: self_assessments (INSERT)
│   ├─ FK: jadwal_audit_id, asesi_id
│   └─ Column: status='draft'
└─ Loop setiap pertanyaan di program:
    ├─ Tabel: jawaban_assessments (INSERT)
    ├─ FK: self_assessment_id, pertanyaan_id
    └─ Column: realisasi ◄─── REALISASI DISIMPAN DI SINI

Step 5: ASESI SUBMIT SELF ASSESSMENT
├─ Tabel: self_assessments (UPDATE)
│   ├─ Column: status='submitted'
│   └─ Column: submitted_at=NOW()
└─ Sistem generate notifikasi ke asesor

Step 6: ASESOR VERIFIKASI JAWABAN ASESI
├─ Check: Status self_assessment='submitted'? ✅
├─ Loop setiap jawaban_assessment:
│   └─ Ambil: target (dari pertanyaan) + realisasi (dari jawaban)
├─ Tabel: verifikasi_assessments (INSERT)
│   ├─ FK: jawaban_assessment_id, asesor_id, jadwal_audit_id
│   ├─ Column: status (belum/lulus/tidak)
│   └─ Column: catatan
└─ Tabel: self_assessments (UPDATE)
    ├─ Column: status='verified'
    └─ Column: verified_at=NOW()
```

---

## ❌ MASALAH YANG AKAN TERJADI JIKA TIDAK DIPERBAIKI

### 1. Data Integrity Issues
```
❌ Verifikasi bisa dibuat tanpa jawaban dari asesi
❌ Tidak bisa trace siapa asesi yang menjawab apa
❌ Target bisa diubah arbitrary tanpa relasi ke pertanyaan
❌ Tidak ada audit trail lengkap
```

### 2. Business Logic Breaks
```
❌ Asesi tidak tahu harus isi apa (pertanyaan tidak ada)
❌ Tidak ada tracking submission asesi
❌ Asesor tidak bisa verifikasi dengan benar (data tidak konsisten)
❌ Laporan tidak akurat
```

### 3. Role-Based Access Control Issues
```
❌ Siapa yang boleh buat verifikasi? Controller tidak jelas
❌ Asesi bisa akses verifikasi sebelum submit? Belum ada validasi
❌ Asesor bisa verifikasi auditan lain? Belum ada auth
```

---

## ✅ CHECKLIST STATUS SAAT INI

### Database Check:
- [x] `program_audit` ✅ Ada, struktur OK
- [x] `jadwal_audit` ✅ Ada, struktur OK
- [x] `jadwal_audit_asesor` ✅ Ada, struktur OK
- [ ] `pertanyaan_audit` ❌ **MISSING - CRITICAL**
- [ ] `self_assessment` ❌ **MISSING - CRITICAL**
- [ ] `jawaban_assessment` ❌ **MISSING - CRITICAL**
- [ ] `verifikasi_assessments` ❌ **SALAH STRUKTUR - CRITICAL**

### Model Check:
- [x] `ProgramAudit` ✅ Ada, relasi OK
- [x] `JadwalAudit` ✅ Ada, relasi OK
- [ ] `PertanyaanAudit` ❌ **MISSING**
- [ ] `SelfAssessment` ❌ **MISSING**
- [ ] `JawabanAssessment` ❌ **MISSING**
- [ ] `VerifikasiAssessment` ❌ **MISSING**
- [x] `User` ✅ Ada, relasi OK

### Controller Check:
- [x] `ProgramAuditController` ✅ Ada
- [x] `JadwalAuditController` ✅ Ada
- [ ] `PertanyaanController` ❌ **MISSING**
- [ ] `SelfAssessmentController` ❌ **MISSING**
- [ ] `VerifikasiController` ❌ **SALAH IMPLEMENTASI - Harus relasi ke jawaban**
- [x] `AuthController` ✅ Ada

### Route Check:
- [x] Program Audit Routes ✅ Ada
- [x] Jadwal Audit Routes ✅ Ada
- [ ] Pertanyaan Routes ❌ **MISSING**
- [ ] Self Assessment Routes ❌ **MISSING**
- [ ] Verifikasi Routes ❌ **TIDAK SESUAI**

---

## 🎯 ACTION PLAN - URUTAN PERBAIKAN

### FASE 1: Database Restructuring (CRITICAL)
**Priority:** 🔴 URGENT

1. ✏️ **Buat Migration: `pertanyaan_audit`**
   - Foreign key ke `program_audit` dan `users` (asesor)
   - Kolom: pertanyaan, deskripsi, target
   
2. ✏️ **Buat Migration: `self_assessments`**
   - Foreign key ke `jadwal_audit` dan `users` (asesi)
   - Status flow: draft → submitted → verified
   
3. ✏️ **Buat Migration: `jawaban_assessments`**
   - Foreign key ke `self_assessments` dan `pertanyaan_audit`
   - Kolom: realisasi, deskripsi
   
4. ❌ **Drop/Rename Migration: `verifikasi_audit`**
   - Hapus struktur lama yang salah
   - Buat migration baru: `verifikasi_assessments`
   
5. ✏️ **Buat Migration: `verifikasi_assessments` (CORRECT)**
   - Foreign key ke `jawaban_assessments`, `users` (asesor), `jadwal_audit`
   - Status: belum, lulus, tidak
   - Kolom: catatan, verified_at

### FASE 2: Models Creation
**Priority:** 🟡 HIGH

1. Buat `PertanyaanAudit.php` dengan relasi:
   - `belongsTo(ProgramAudit)`
   - `belongsTo(User)` (asesor)
   - `hasMany(JawabanAssessment)`

2. Buat `SelfAssessment.php` dengan relasi:
   - `belongsTo(JadwalAudit)`
   - `belongsTo(User)` (asesi)
   - `hasMany(JawabanAssessment)`

3. Buat `JawabanAssessment.php` dengan relasi:
   - `belongsTo(SelfAssessment)`
   - `belongsTo(PertanyaanAudit)`
   - `hasOne(VerifikasiAssessment)`

4. Update `VerifikasiAudit.php` → Rename ke `VerifikasiAssessment.php`:
   - `belongsTo(JawabanAssessment)`
   - `belongsTo(User)` (asesor)
   - `belongsTo(JadwalAudit)`

### FASE 3: Controllers & Services
**Priority:** 🟡 HIGH

1. Buat `PertanyaanController.php`:
   - CRUD untuk pertanyaan
   - Validasi: Hanya asesor yang buat program
   
2. Buat `SelfAssessmentController.php`:
   - Index: Lihat jadwal audit untuk unit kerja asesi
   - Create: Buat form self assessment
   - Store: Simpan jawaban
   - Update: Update jawaban (hanya draft)
   - Submit: Ubah status dari draft ke submitted
   
3. Update `VerifikasiAuditController.php` → Rename ke `VerifikasiController.php`:
   - Index: Filter berdasarkan jadwal
   - Show: Detail verifikasi + jawaban asesi
   - Verify: Update status verifikasi
   - Validasi: Hanya asesor yang di jadwal yang bisa verifikasi

### FASE 4: Routes Update
**Priority:** 🟡 HIGH

```php
// Pertanyaan Routes
Route::prefix('/pertanyaan')->name('pertanyaan.')->middleware('auth')->group(...);

// Self Assessment Routes  
Route::prefix('/self-assessment')->name('self-assessment.')->middleware('auth')->group(...);

// Verifikasi Routes (Updated)
Route::prefix('/verifikasi')->name('verifikasi.')->middleware('auth')->group(...);
```

### FASE 5: Views Creation
**Priority:** 🟡 MEDIUM

Lihat detail di bagian "Views Needed" di bawah

### FASE 6: Seeding & Testing
**Priority:** 🟢 LOW

- Buat seeder dengan data test lengkap
- Test alur dari awal hingga verifikasi

---

## 📁 FILES YANG PERLU DIBUAT/DIPERBAIKI

### Yang HARUS Dibuat:
```
✏️ database/migrations/XXXX_XX_XX_XXXXXX_create_pertanyaan_audit_table.php
✏️ database/migrations/XXXX_XX_XX_XXXXXX_create_self_assessments_table.php
✏️ database/migrations/XXXX_XX_XX_XXXXXX_create_jawaban_assessments_table.php
✏️ database/migrations/XXXX_XX_XX_XXXXXX_create_verifikasi_assessments_table.php

✏️ app/Models/PertanyaanAudit.php
✏️ app/Models/SelfAssessment.php
✏️ app/Models/JawabanAssessment.php
✏️ app/Models/VerifikasiAssessment.php

✏️ app/Http/Controllers/PertanyaanController.php
✏️ app/Http/Controllers/SelfAssessmentController.php
✏️ app/Http/Controllers/VerifikasiController.php (Update dari VerifikasiAuditController)

✏️ app/Http/Requests/StorePertanyaanRequest.php
✏️ app/Http/Requests/StoreSelfAssessmentRequest.php
✏️ app/Http/Requests/StoreVerifikasiAssessmentRequest.php

✏️ app/Services/SelfAssessmentService.php
✏️ app/Services/VerifikasiAssessmentService.php
```

### Yang HARUS Diubah:
```
❌ database/migrations/2025_12_11_080452_create_verifikasi_audit.php
   → Drop atau rename (tidak bisa digunakan lagi)
   
❌ app/Models/VerifikasiAudit.php
   → Update dengan relasi yang benar (atau rename ke VerifikasiAssessment)
   
⚠️  app/Http/Controllers/VerifikasiAuditController.php
   → Update logic (rename ke VerifikasiController)
   
⚠️  app/Models/ProgramAudit.php
   → Tambah relasi: hasMany(PertanyaanAudit)
   
⚠️  app/Models/JadwalAudit.php
   → Tambah relasi: hasMany(SelfAssessment)
   
⚠️  app/Models/User.php
   → Tambah relasi: hasMany(PertanyaanAudit), hasMany(SelfAssessment), hasMany(VerifikasiAssessment)
```

---

## 🎨 VIEWS NEEDED

### Pertanyaan Views:
```
resources/views/pertanyaan/
├── index.blade.php          # Daftar pertanyaan per program
├── create.blade.php         # Form buat pertanyaan
├── edit.blade.php           # Form edit pertanyaan
└── show.blade.php           # Detail pertanyaan (optional)
```

### Self Assessment Views:
```
resources/views/self-assessment/
├── index.blade.php          # Daftar audit yang harus diisi asesi
├── create.blade.php         # Form isi self assessment
├── show.blade.php           # Detail self assessment (read-only)
└── preview.blade.php        # Preview sebelum submit
```

### Verifikasi Views:
```
resources/views/verifikasi/
├── index.blade.php          # Daftar verifikasi (filter by jadwal)
├── show.blade.php           # Detail verifikasi + jawaban
├── verify.blade.php         # Form verifikasi
└── report.blade.php         # Laporan hasil verifikasi
```

---

## 📊 VALIDATION RULES YANG HARUS DITERAPKAN

### Pertanyaan:
```php
'program_audit_id' => 'required|exists:program_audit,id',
'pertanyaan' => 'required|string|max:500',
'target' => 'required|integer|min:0|max:100',  // Persentase target
```

### Self Assessment:
```php
'jadwal_audit_id' => 'required|exists:jadwal_audit,id',
// Validasi: Asesi hanya bisa isi untuk unit kerja sendiri
// Validasi: Jadwal harus untuk unit kerja asesi
```

### Jawaban Assessment:
```php
'pertanyaan_id' => 'required|exists:pertanyaan_audit,id',
'realisasi' => 'required|integer|min:0|max:100',
'deskripsi' => 'nullable|string|max:1000',
```

### Verifikasi Assessment:
```php
'jawaban_assessment_id' => 'required|exists:jawaban_assessments,id',
'status' => 'required|in:belum,lulus,tidak',
'catatan' => 'nullable|string|max:1000',
// Validasi: Hanya asesor di jadwal yang bisa verifikasi
// Validasi: Hanya bisa verifikasi jika self_assessment->status='submitted'
```

---

## 🔐 AUTHORIZATION RULES

### Pertanyaan:
```
- Hanya Asesor yang buat Program bisa buat Pertanyaan untuk Program itu
- Hanya Asesor yang buat Pertanyaan bisa edit/delete
```

### Self Assessment:
```
- Hanya Asesi (role='Asesi') bisa buat/isi Self Assessment
- Hanya bisa untuk jadwal audit yang ada di unit kerja asesi
- Hanya Asesi yang membuat bisa edit (hanya jika status='draft')
- Hanya Asesi yang membuat bisa submit
```

### Verifikasi Assessment:
```
- Hanya Asesor yang ada di jadwal_audit_asesor bisa verify
- Hanya bisa verify self_assessment yang status='submitted'
- Hanya Asesor (ketua/anggota) bisa verify
```

---

## 🚀 KESIMPULAN

Sistem audit Anda memiliki **alur data yang fundamental salah**. Masalah bukan hanya di kode, tapi di **struktur database** yang tidak mendukung alur bisnis yang benar.

### Perubahan yang Diperlukan:
1. ✏️ **4 Migration baru** untuk tabel yang missing
2. ✏️ **1 Migration** untuk drop/fix verifikasi_audit
3. ✏️ **6 Model baru/update**
4. ✏️ **3 Controller baru/update**
5. ✏️ **Perubahan di Routes**
6. ✏️ **9 View baru**

### Estimasi Waktu:
- Database restructuring: 1-2 jam
- Models & Controllers: 2-3 jam
- Views & Testing: 2-3 jam
- **Total: 5-8 jam** untuk implementasi lengkap

### ROI Perbaikan:
- ✅ Alur bisnis sesuai requirement
- ✅ Data integrity terjaga
- ✅ Authorization & security proper
- ✅ Mudah untuk expand feature di masa depan
- ✅ Report & analytics accurate

---

**Status Rekomendasi:** 🟢 **SIAP UNTUK IMPLEMENTASI**

Saya siap membantu implementasi langkah demi langkah. Mulai dengan Phase 1 (Database Restructuring)?

