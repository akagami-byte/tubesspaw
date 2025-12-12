# 📁 INVENTORY FILE SISTEM AUDIT

**Tanggal:** 12 Desember 2025  
**Tujuan:** Tracking file yang ada, hilang, dan perlu diperbaiki

---

## ✅ FILE YANG SUDAH ADA & OK

### Database Migrations ✅
```
✅ database/migrations/0001_01_01_000000_create_users_table.php
✅ database/migrations/0001_01_01_000001_create_cache_table.php
✅ database/migrations/0001_01_01_000002_create_jobs_table.php
✅ database/migrations/2025_12_09_180803_create_program_audit_table.php
✅ database/migrations/2025_12_09_181517_create_jadwal_audit_table.php
✅ database/migrations/2025_12_10_235040_create_jadwal_audit_asesor_table.php
```

### Models ✅
```
✅ app/Models/User.php                    (Ada, struktur OK, relasi perlu ditambah)
✅ app/Models/ProgramAudit.php            (Ada, struktur OK, relasi perlu ditambah)
✅ app/Models/JadwalAudit.php             (Ada, struktur OK, relasi perlu ditambah)
⚠️  app/Models/VerifikasiAudit.php        (Ada tapi STRUKTUR SALAH, harus di-rename & fix)
```

### Controllers ✅
```
✅ app/Http/Controllers/AuthController.php
✅ app/Http/Controllers/ProgramAuditController.php
✅ app/Http/Controllers/JadwalAuditController.php
⚠️  app/Http/Controllers/VerifikasiAuditController.php  (SALAH, harus diperbaiki/rename)
✅ app/Http/Controllers/Api/AsesorController.php
```

### Routes ✅
```
✅ routes/web.php                         (Ada, perlu ditambah route untuk Pertanyaan, Self Assessment, Verifikasi)
✅ routes/Api/api.php                     (Ada)
✅ routes/console.php                     (Ada)
```

### Services ✅
```
✅ app/Services/JadwalAuditService.php     (Ada, struktur OK)
```

### Form Requests ✅
```
✅ app/Http/Requests/StoreJadwalAuditRequest.php
```

### Views ⚠️
```
✅ resources/views/welcome.blade.php
✅ resources/views/dashboard.blade.php   (Diasumsikan ada)
✅ resources/views/layouts/             (Ada)
✅ resources/views/auth/                (Ada untuk login/register)
✅ resources/views/asesor/              (Ada, termasuk verifikasi view)
⚠️  resources/views/program-audit/      (Ada tapi tidak lengkap)
⚠️  resources/views/jadwal-audit/       (Ada tapi tidak lengkap)
```

### Documentation 📄
```
✅ README.md                              (Ada, default Laravel)
✅ Berbagai file .md untuk dokumentasi
```

---

## ❌ FILE YANG HILANG (HARUS DIBUAT)

### Database Migrations ❌
```
❌ database/migrations/XXXX_XX_XX_XXXXXX_create_pertanyaan_audit_table.php
   → CRITICAL - Tempat menyimpan TARGET dari Asesor

❌ database/migrations/XXXX_XX_XX_XXXXXX_create_self_assessments_table.php
   → CRITICAL - Tracking submission dari Asesi

❌ database/migrations/XXXX_XX_XX_XXXXXX_create_jawaban_assessments_table.php
   → CRITICAL - Tempat menyimpan REALISASI dari Asesi

❌ database/migrations/XXXX_XX_XX_XXXXXX_create_verifikasi_assessments_table.php
   → CRITICAL - Replace verifikasi_audit dengan struktur yang benar

❌ database/migrations/XXXX_XX_XX_XXXXXX_drop_verifikasi_audit_table.php
   → CRITICAL - Hapus tabel lama yang salah
```

### Models ❌
```
❌ app/Models/PertanyaanAudit.php
   → Hubungkan: ProgramAudit, User (asesor), JawabanAssessment

❌ app/Models/SelfAssessment.php
   → Hubungkan: JadwalAudit, User (asesi), JawabanAssessment
   → Status flow: draft → submitted → verified

❌ app/Models/JawabanAssessment.php
   → Hubungkan: SelfAssessment, PertanyaanAudit, VerifikasiAssessment

❌ app/Models/VerifikasiAssessment.php
   → NEW MODEL (rename dari VerifikasiAudit)
   → Hubungkan: JawabanAssessment, User (asesor), JadwalAudit
```

### Controllers ❌
```
❌ app/Http/Controllers/PertanyaanController.php
   → CRUD: Create, Read, Update, Delete pertanyaan
   → Auth: Hanya asesor yang buat program

❌ app/Http/Controllers/SelfAssessmentController.php
   → CRUD: Asesi isi, edit, submit self assessment
   → Status management: draft, submitted, verified

❌ app/Http/Controllers/VerifikasiController.php
   → NEW CONTROLLER (rename dari VerifikasiAuditController)
   → Verify jawaban assessment
   → Auth: Hanya asesor di jadwal yang bisa verify
```

### Form Requests ❌
```
❌ app/Http/Requests/StorePertanyaanRequest.php
   → Validasi: program, pertanyaan, target

❌ app/Http/Requests/UpdatePertanyaanRequest.php
   → Same as Store

❌ app/Http/Requests/StoreSelfAssessmentRequest.php
   → Validasi: jadwal_audit, jawaban array

❌ app/Http/Requests/UpdateSelfAssessmentRequest.php
   → Same as Store

❌ app/Http/Requests/StoreVerifikasiAssessmentRequest.php
   → Validasi: jawaban_id, status, catatan

❌ app/Http/Requests/UpdateVerifikasiAssessmentRequest.php
   → Same as Store
```

### Services ❌
```
❌ app/Services/SelfAssessmentService.php
   → Logika: Create, submit, calculate percentage

❌ app/Services/VerifikasiAssessmentService.php
   → Logika: Verify, generate report, validate auth
```

### Views ❌

#### Pertanyaan Views:
```
❌ resources/views/pertanyaan/index.blade.php
   → List pertanyaan per program

❌ resources/views/pertanyaan/create.blade.php
   → Form buat pertanyaan

❌ resources/views/pertanyaan/edit.blade.php
   → Form edit pertanyaan

❌ resources/views/pertanyaan/show.blade.php (optional)
   → Detail pertanyaan
```

#### Self Assessment Views:
```
❌ resources/views/self-assessment/index.blade.php
   → List audit untuk asesi

❌ resources/views/self-assessment/create.blade.php
   → Select jadwal audit

❌ resources/views/self-assessment/form.blade.php
   → Form isi jawaban (reusable)

❌ resources/views/self-assessment/preview.blade.php
   → Preview sebelum submit

❌ resources/views/self-assessment/show.blade.php
   → Read-only view jawaban
```

#### Verifikasi Views:
```
❌ resources/views/verifikasi/index.blade.php
   → List untuk diverifikasi

❌ resources/views/verifikasi/show.blade.php
   → Detail verifikasi + jawaban

❌ resources/views/verifikasi/form.blade.php
   → Form verifikasi (reusable)

❌ resources/views/verifikasi/report.blade.php
   → Laporan hasil verifikasi
```

---

## ⚠️ FILE YANG ADA TAPI PERLU DIPERBAIKI

### Models ⚠️
```
⚠️  app/Models/VerifikasiAudit.php
    Status: SALAH STRUKTUR
    Action: 
    - Option 1: Rename → VerifikasiAssessment.php + Update struktur
    - Option 2: Delete + Create baru dengan struktur benar
    Detail Perbaikan:
    - Tambah relasi: belongsTo(JawabanAssessment)
    - Tambah relasi: belongsTo(User, 'asesor_id')
    - Tambah relasi: belongsTo(JadwalAudit)
    - Hapus: Tidak perlu fillable judul, unit_kerja, target, realisasi
    - Tambah scopes untuk filtering

⚠️  app/Models/User.php
    Status: Ada, relasi perlu ditambah
    Action:
    - Tambah: hasMany(PertanyaanAudit, 'asesor_id', 'pertanyaans')
    - Tambah: hasMany(SelfAssessment, 'asesi_id')
    - Tambah: hasMany(VerifikasiAssessment, 'asesor_id')
    - Tambah: scopeAsesi() untuk filter role asesi

⚠️  app/Models/ProgramAudit.php
    Status: Ada, relasi perlu ditambah
    Action:
    - Tambah: hasMany(PertanyaanAudit, 'pertanyaans')
    - Tambah: scopeWithActivePertanyaans() scope

⚠️  app/Models/JadwalAudit.php
    Status: Ada, relasi perlu ditambah
    Action:
    - Tambah: hasMany(SelfAssessment)
    - Tambah: getPertanyaans() method
```

### Controllers ⚠️
```
⚠️  app/Http/Controllers/VerifikasiAuditController.php
    Status: LOGIKA SALAH
    Action:
    - Rename → VerifikasiController.php
    - Update method index():
      FROM: Query verifikasi_audit table langsung
      TO: Query jawaban_assessments dengan relasi
    - Update method store():
      FROM: Input target & realisasi manual
      TO: Ambil dari jawaban_assessment relasi
    - Tambah validasi: self_assessment harus status='submitted'
    - Tambah auth check: asesor harus di jadwal_audit_asesor
```

### Routes ⚠️
```
⚠️  routes/web.php
    Status: Incomplete
    Action:
    - Tambah route group untuk Pertanyaan
    - Tambah route group untuk Self Assessment
    - Update route group untuk Verifikasi (auth check yang lebih ketat)
```

### Views ⚠️
```
⚠️  resources/views/asesor/verifikasi.blade.php
    Status: Ada tapi masih using verifikasi_audit table
    Action:
    - Update query ke verifikasi_assessments
    - Update display untuk show relasi ke jawaban
    - Tambah kolom: target (dari pertanyaan), realisasi (dari jawaban)

⚠️  resources/views/program-audit/
    Status: Ada tapi mungkin tidak lengkap
    Action:
    - Verify: index, create, edit, show ada
    - Check: relasi ke pertanyaan ditampilkan dengan baik

⚠️  resources/views/jadwal-audit/
    Status: Ada tapi mungkin tidak lengkap
    Action:
    - Verify: index, create, show ada
    - Check: relasi ke self_assessments ditampilkan
```

---

## 📊 SUMMARY INVENTORY

### Persentase Completion:

```
Database Migrations:  ██░░░░░░░░ 20% (4 of 9)
Models:             ░░░░░░░░░░  0% (0 of 8 baru, need 4 updates)
Controllers:        ░░░░░░░░░░  0% (0 of 3 baru, need 1 update)
Form Requests:      ░░░░░░░░░░  0% (0 of 6)
Services:           ░░░░░░░░░░  0% (0 of 2)
Views:              ░░░░░░░░░░  0% (0 of 9+)
Routes:             ░░░░░░░░░░  0% (0 of 3 groups)
─────────────────────────────────
OVERALL:            ░░░░░░░░░░  7%
```

### File Count:

| Category | Existing | Missing | To Update | Total |
|----------|----------|---------|-----------|-------|
| Migrations | 6 | 5 | 1 | 12 |
| Models | 4 | 4 | 3 | 11 |
| Controllers | 5 | 3 | 1 | 9 |
| Form Requests | 1 | 6 | 0 | 7 |
| Services | 1 | 2 | 0 | 3 |
| Views | ~5 | 9+ | 2 | ~16 |
| Routes | 1 | 0 | 1 | 2 |
| **TOTAL** | **~23** | **~29** | **~8** | **~60** |

---

## 🎯 NEXT STEPS

### Untuk mulai implementasi:

**Step 1: Database (Copy dari ACTION_PLAN_IMPLEMENTASI.md)**
```bash
# Buat 5 migration files baru
php artisan make:migration create_pertanyaan_audit_table
php artisan make:migration create_self_assessments_table
php artisan make:migration create_jawaban_assessments_table
php artisan make:migration create_verifikasi_assessments_table
php artisan make:migration drop_verifikasi_audit_table

# Copy kode dari ACTION_PLAN_IMPLEMENTASI.md ke setiap migration file
# Run migrations
php artisan migrate
```

**Step 2: Models (Copy dari ACTION_PLAN_IMPLEMENTASI.md)**
```bash
# Buat 4 model file baru
php artisan make:model PertanyaanAudit
php artisan make:model SelfAssessment
php artisan make:model JawabanAssessment
php artisan make:model VerifikasiAssessment

# Copy kode dari ACTION_PLAN_IMPLEMENTASI.md
# Update 3 existing models (User, ProgramAudit, JadwalAudit)
```

**Step 3: Controllers & Form Requests**
```bash
# Buat 3 controller file baru
php artisan make:controller PertanyaanController --resource
php artisan make:controller SelfAssessmentController --resource
php artisan make:controller VerifikasiController --resource

# Buat 6 form request files
php artisan make:request StorePertanyaanRequest
# ... dan 5 lainnya

# Copy kode dari ACTION_PLAN_IMPLEMENTASI.md
# Update 1 existing controller (VerifikasiAuditController)
```

**Step 4: Routes**
- Update `routes/web.php` dengan route baru

**Step 5: Views**
- Buat 9+ view files baru
- Update 2 existing view files

**Step 6: Testing**
- Run migrations
- Test alur dari awal hingga akhir

---

## 📝 CHECKLIST: FILE YANG HARUS DIBUAT HARI INI

- [ ] 5 Migration files (pertanyaan, self_assessment, jawaban, verifikasi baru, drop verifikasi lama)
- [ ] 4 Model files baru (Pertanyaan, SelfAssessment, Jawaban, VerifikasiAssessment)
- [ ] 3 Model files update (User, Program, Jadwal)
- [ ] 3 Controller files baru (Pertanyaan, SelfAssessment, Verifikasi)
- [ ] 6 Form Request files
- [ ] Update routes/web.php
- [ ] 9+ View files baru
- [ ] 2 Service files

**Total: ~60 file perlu dibuat/update**

---

**Status:** 🟢 **READY TO START**

Semua file telah diinventori. Siap untuk mulai implementasi!

