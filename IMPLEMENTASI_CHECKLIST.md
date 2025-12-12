# ✅ CHECKLIST PERBAIKAN SISTEM AUDIT

**Last Updated:** 12 Desember 2025  
**Status:** Ready for Implementation

---

## 📊 RINGKASAN STATUS

| Komponen | Status | Priority | Est. Time |
|----------|--------|----------|-----------|
| Database Structure | 🔴 BROKEN | CRITICAL | 1-2 jam |
| Models | 🔴 INCOMPLETE | CRITICAL | 1-2 jam |
| Controllers | 🟡 PARTIAL | HIGH | 1-2 jam |
| Routes | 🟡 PARTIAL | HIGH | 30 min |
| Views | 🔴 MISSING | MEDIUM | 2-3 jam |
| Form Requests | 🔴 MISSING | HIGH | 1 jam |
| Services | 🟡 PARTIAL | MEDIUM | 1 jam |
| **TOTAL** | **🔴 CRITICAL** | - | **6-8 jam** |

---

## 🗂️ DATABASE STRUCTURE CHECKLIST

### Tabel yang HARUS Dibuat:

- [ ] **pertanyaan_audit**
  - [ ] id (PK)
  - [ ] program_audit_id (FK)
  - [ ] asesor_id (FK)
  - [ ] pertanyaan (string)
  - [ ] deskripsi (text, nullable)
  - [ ] **target** (integer) ← **CRITICAL: TARGET DISIMPAN DI SINI**
  - [ ] is_active (boolean)
  - [ ] timestamps
  - [ ] indexes: program_audit_id, asesor_id
  - [ ] Validasi: exists:program_audit,id | exists:users,id

- [ ] **self_assessments**
  - [ ] id (PK)
  - [ ] jadwal_audit_id (FK)
  - [ ] asesi_id (FK)
  - [ ] **status** (enum: draft, submitted, verified) ← **CRITICAL: STATUS FLOW**
  - [ ] submitted_at (datetime, nullable)
  - [ ] verified_at (datetime, nullable)
  - [ ] timestamps
  - [ ] unique: jadwal_audit_id, asesi_id ← **Satu asesi sekali per jadwal**
  - [ ] indexes: jadwal_audit_id, asesi_id, status

- [ ] **jawaban_assessments**
  - [ ] id (PK)
  - [ ] self_assessment_id (FK)
  - [ ] pertanyaan_id (FK)
  - [ ] **realisasi** (integer) ← **CRITICAL: REALISASI DISIMPAN DI SINI**
  - [ ] deskripsi (text, nullable)
  - [ ] timestamps
  - [ ] unique: self_assessment_id, pertanyaan_id ← **Satu pertanyaan sekali dijawab**
  - [ ] indexes: self_assessment_id, pertanyaan_id

- [ ] **verifikasi_assessments** (REPLACE verifikasi_audit)
  - [ ] id (PK)
  - [ ] **jawaban_assessment_id** (FK) ← **CRITICAL: RELASI KE JAWABAN**
  - [ ] asesor_id (FK)
  - [ ] jadwal_audit_id (FK)
  - [ ] status (enum: belum, lulus, tidak)
  - [ ] catatan (text, nullable)
  - [ ] verified_at (datetime, nullable)
  - [ ] timestamps
  - [ ] unique: jawaban_assessment_id ← **Satu jawaban diverifikasi sekali**
  - [ ] indexes: asesor_id, jadwal_audit_id, status

### Tabel yang HARUS Dihapus:

- [ ] ❌ **verifikasi_audit** (struktur lama yang salah)
  - [ ] Buat migration untuk drop
  - [ ] Backup data jika diperlukan

### Foreign Keys yang HARUS Ditambah:

- [ ] PertanyaanAudit.asesor_id → users.id
- [ ] SelfAssessment.asesi_id → users.id
- [ ] JawabanAssessment.pertanyaan_id → pertanyaan_audit.id
- [ ] VerifikasiAssessment.jawaban_assessment_id → jawaban_assessments.id
- [ ] VerifikasiAssessment.asesor_id → users.id

---

## 🏗️ MODELS CHECKLIST

### Models yang HARUS Dibuat:

- [ ] **PertanyaanAudit.php**
  - [ ] belongsTo(ProgramAudit)
  - [ ] belongsTo(User, 'asesor_id')
  - [ ] hasMany(JawabanAssessment)
  - [ ] scopeActive()
  - [ ] scopeForProgram()
  - [ ] scopeByAsesor()

- [ ] **SelfAssessment.php**
  - [ ] belongsTo(JadwalAudit)
  - [ ] belongsTo(User, 'asesi_id')
  - [ ] hasMany(JawabanAssessment)
  - [ ] canEdit() method
  - [ ] isSubmitted() method
  - [ ] calculateOverallPercentage() method
  - [ ] scopeForJadwal()
  - [ ] scopeByAsesi()
  - [ ] scopeWithStatus()
  - [ ] scopeSubmitted()
  - [ ] scopeNotVerified()

- [ ] **JawabanAssessment.php**
  - [ ] belongsTo(SelfAssessment)
  - [ ] belongsTo(PertanyaanAudit, 'pertanyaan_id')
  - [ ] hasOne(VerifikasiAssessment)
  - [ ] getPersentaseAttribute
  - [ ] isVerified() method
  - [ ] getVerificationStatus() method
  - [ ] scopeForAssessment()
  - [ ] scopeVerified()
  - [ ] scopeNotVerified()

- [ ] **VerifikasiAssessment.php** (replace VerifikasiAudit)
  - [ ] belongsTo(JawabanAssessment)
  - [ ] belongsTo(User, 'asesor_id')
  - [ ] belongsTo(JadwalAudit)
  - [ ] getStatusLabelAttribute
  - [ ] isVerified() method
  - [ ] scopeForJadwal()
  - [ ] scopeByAsesor()
  - [ ] scopeWithStatus()
  - [ ] scopeLulus()
  - [ ] scopeTidakLulus()

### Models yang HARUS Di-Update:

- [ ] **ProgramAudit.php**
  - [ ] Tambah: hasMany(PertanyaanAudit, 'pertanyaans')
  - [ ] Tambah: scopeWithActivePertanyaans()

- [ ] **JadwalAudit.php**
  - [ ] Tambah: hasMany(SelfAssessment)
  - [ ] Tambah: getPertanyaans() method

- [ ] **User.php**
  - [ ] Tambah: hasMany(PertanyaanAudit, 'asesor_id', 'pertanyaans')
  - [ ] Tambah: hasMany(SelfAssessment, 'asesi_id')
  - [ ] Tambah: hasMany(VerifikasiAssessment, 'asesor_id')
  - [ ] Tambah: scopeAsesi()

---

## 🎮 CONTROLLERS CHECKLIST

### Controllers yang HARUS Dibuat:

- [ ] **PertanyaanController.php**
  - [ ] index() - List pertanyaan per program
  - [ ] create() - Form create
  - [ ] store() - Simpan pertanyaan baru
  - [ ] edit() - Form edit
  - [ ] update() - Update pertanyaan
  - [ ] destroy() - Hapus pertanyaan
  - [ ] Authorization check: Hanya asesor yang buat program

- [ ] **SelfAssessmentController.php**
  - [ ] index() - List audit untuk asesi
  - [ ] create() - Select jadwal audit
  - [ ] store() - Buat self assessment baru (status=draft)
  - [ ] show() - Detail self assessment
  - [ ] edit() - Edit jawaban (hanya jika draft)
  - [ ] update() - Update jawaban
  - [ ] submit() - Submit self assessment (status=submitted)
  - [ ] Authorization check: Hanya asesi sendiri

- [ ] **VerifikasiController.php** (rename dari VerifikasiAuditController)
  - [ ] index() - List verifikasi untuk asesor
  - [ ] show() - Detail verifikasi + jawaban asesi
  - [ ] create() - Form verifikasi per jawaban
  - [ ] store() - Simpan verifikasi baru
  - [ ] update() - Update verifikasi
  - [ ] Authorization check: Hanya asesor di jadwal

### Controllers yang HARUS Di-Update:

- [ ] **VerifikasiAuditController.php** → VerifikasiController.php
  - [ ] Ubah logic dari direct input menjadi relasi ke jawaban
  - [ ] Tambah validasi: self_assessment harus status='submitted'
  - [ ] Tambah: jawaban_assessment_id (FK)
  - [ ] Tambah: asesor_id (FK)
  - [ ] Hapus: judul, unit_kerja (ambil dari relasi)
  - [ ] Hapus: input target & realisasi (ambil dari relasi)

---

## 📮 FORM REQUESTS CHECKLIST

- [ ] **StorePertanyaanRequest.php**
  - [ ] program_audit_id: required|exists
  - [ ] pertanyaan: required|string|max:500
  - [ ] deskripsi: nullable|string
  - [ ] target: required|integer|min:0|max:100
  - [ ] Custom messages

- [ ] **StoreSelfAssessmentRequest.php**
  - [ ] jadwal_audit_id: required|exists
  - [ ] jawaban array: required
  - [ ] jawaban.*.pertanyaan_id: required|exists
  - [ ] jawaban.*.realisasi: required|integer|min:0|max:100
  - [ ] jawaban.*.deskripsi: nullable|string
  - [ ] Custom messages

- [ ] **StoreVerifikasiAssessmentRequest.php**
  - [ ] jawaban_assessment_id: required|exists
  - [ ] status: required|in:belum,lulus,tidak
  - [ ] catatan: nullable|string
  - [ ] Custom messages

- [ ] **UpdatePertanyaanRequest.php** (same as Store)

- [ ] **UpdateSelfAssessmentRequest.php** (same as Store)

- [ ] **UpdateVerifikasiAssessmentRequest.php** (same as Store)

---

## 🛣️ ROUTES CHECKLIST

- [ ] **Pertanyaan Routes** (protected)
  ```php
  Route::prefix('/pertanyaan')->name('pertanyaan.')->middleware('auth')->group(function () {
      Route::get('/', ...index)
      Route::get('/create', ...create)
      Route::post('/', ...store)
      Route::get('/{pertanyaan}', ...show)
      Route::get('/{pertanyaan}/edit', ...edit)
      Route::put('/{pertanyaan}', ...update)
      Route::delete('/{pertanyaan}', ...destroy)
  });
  ```

- [ ] **Self Assessment Routes** (protected)
  ```php
  Route::prefix('/self-assessment')->name('self-assessment.')->middleware('auth')->group(function () {
      Route::get('/', ...index)
      Route::get('/create', ...create)
      Route::post('/', ...store)
      Route::get('/{self_assessment}', ...show)
      Route::get('/{self_assessment}/edit', ...edit)
      Route::put('/{self_assessment}', ...update)
      Route::post('/{self_assessment}/submit', ...submit) // ← Special action
  });
  ```

- [ ] **Verifikasi Routes** (protected)
  ```php
  Route::prefix('/verifikasi')->name('verifikasi.')->middleware('auth')->group(function () {
      Route::get('/', ...index)
      Route::get('/{verifikasi}', ...show)
      Route::get('/{verifikasi}/create', ...create)
      Route::post('/{verifikasi}', ...store)
      Route::put('/{verifikasi}', ...update)
  });
  ```

---

## 🎨 VIEWS CHECKLIST

### Views Pertanyaan:
- [ ] `resources/views/pertanyaan/index.blade.php`
  - [ ] List pertanyaan per program
  - [ ] Filter by program
  - [ ] Button: Create, Edit, Delete
  - [ ] Show: pertanyaan, target, status

- [ ] `resources/views/pertanyaan/create.blade.php`
  - [ ] Form: program, pertanyaan, deskripsi, target
  - [ ] Submit button
  - [ ] Cancel link

- [ ] `resources/views/pertanyaan/edit.blade.php`
  - [ ] Same as create, pre-filled dengan data

- [ ] `resources/views/pertanyaan/show.blade.php` (optional)
  - [ ] Detail pertanyaan
  - [ ] Tombol edit/delete

### Views Self Assessment:
- [ ] `resources/views/self-assessment/index.blade.php`
  - [ ] List jadwal audit untuk unit kerja asesi
  - [ ] Status: Belum diisi, draft, submitted, verified
  - [ ] Action: Create/Continue

- [ ] `resources/views/self-assessment/create.blade.php`
  - [ ] Select jadwal audit
  - [ ] Redirect ke form isi jawaban

- [ ] `resources/views/self-assessment/form.blade.php` (reusable)
  - [ ] Loop pertanyaan dari program
  - [ ] Input per pertanyaan: realisasi (0-100), deskripsi
  - [ ] Progress bar
  - [ ] Button: Save as Draft, Preview, Submit

- [ ] `resources/views/self-assessment/preview.blade.php`
  - [ ] Preview semua jawaban
  - [ ] Show: target, realisasi, persentase
  - [ ] Button: Edit, Confirm Submit

- [ ] `resources/views/self-assessment/show.blade.php`
  - [ ] Read-only view jawaban
  - [ ] Show: verification status jika ada

### Views Verifikasi:
- [ ] `resources/views/verifikasi/index.blade.php`
  - [ ] List jawaban untuk diverifikasi (status=submitted)
  - [ ] Filter: jadwal, status
  - [ ] Show: asesi, program, pertanyaan, realisasi, target
  - [ ] Action: Verify

- [ ] `resources/views/verifikasi/show.blade.php`
  - [ ] Detail jawaban + verification history
  - [ ] Show comparison: target vs realisasi
  - [ ] Show: pertanyaan, deskripsi dari asesi
  - [ ] Show: catatan dari asesor (jika sudah diverifika)

- [ ] `resources/views/verifikasi/form.blade.php` (reusable)
  - [ ] Display jawaban asesi (read-only)
  - [ ] Form verify: status, catatan
  - [ ] Button: Save, Verify All

- [ ] `resources/views/verifikasi/report.blade.php`
  - [ ] Summary hasil verifikasi
  - [ ] Statistics: lulus, tidak lulus, belum
  - [ ] Export option

---

## 🔧 SERVICES CHECKLIST

- [ ] **SelfAssessmentService.php**
  - [ ] createSelfAssessment() - Create with jawaban
  - [ ] updateJawaban() - Update jawaban
  - [ ] submitSelfAssessment() - Set status to submitted
  - [ ] calculatePercentage() - Calculate overall %
  - [ ] validateCanEdit() - Check if still in draft
  - [ ] validateCanSubmit() - Check all jawaban filled

- [ ] **VerifikasiAssessmentService.php**
  - [ ] verifyJawaban() - Create verifikasi
  - [ ] validateCanVerify() - Check auth & status
  - [ ] generateReport() - Generate laporan verifikasi
  - [ ] calculateStats() - Count lulus/tidak/belum

---

## 🔐 AUTHORIZATION & VALIDATION

### Authorization Rules:

- [ ] **Pertanyaan:**
  - [ ] Only Asesor who created the program can create pertanyaan
  - [ ] Only creator can edit/delete

- [ ] **Self Assessment:**
  - [ ] Only Asesi can create
  - [ ] Only for jadwal audit in their unit
  - [ ] Only creator can edit/submit

- [ ] **Verifikasi:**
  - [ ] Only Asesor in jadwal_audit_asesor
  - [ ] Only for self_assessment with status='submitted'
  - [ ] Cannot verify same jawaban twice

### Validation Rules:

- [ ] **Pertanyaan:**
  - [ ] Program harus ada
  - [ ] Target: 0-100

- [ ] **Self Assessment:**
  - [ ] Jadwal harus untuk unit kerja asesi
  - [ ] Semua pertanyaan harus dijawab sebelum submit
  - [ ] Realisasi: 0-100

- [ ] **Verifikasi:**
  - [ ] Jawaban harus exist
  - [ ] Self assessment harus status='submitted'
  - [ ] Asesor harus ada di jadwal

---

## 📊 MIGRATION SCRIPT (READY TO RUN)

```bash
# Step 1: Create migrations
php artisan make:migration create_pertanyaan_audit_table
php artisan make:migration create_self_assessments_table
php artisan make:migration create_jawaban_assessments_table
php artisan make:migration create_verifikasi_assessments_table
php artisan make:migration drop_verifikasi_audit_table

# Step 2: Copy kode dari ACTION_PLAN_IMPLEMENTASI.md ke migration files

# Step 3: Run migrations
php artisan migrate

# Step 4: Create Models
php artisan make:model PertanyaanAudit
php artisan make:model SelfAssessment
php artisan make:model JawabanAssessment
php artisan make:model VerifikasiAssessment

# Step 5: Create Controllers
php artisan make:controller PertanyaanController --resource
php artisan make:controller SelfAssessmentController --resource
php artisan make:controller VerifikasiController --resource

# Step 6: Create Form Requests
php artisan make:request StorePertanyaanRequest
php artisan make:request StoreSelfAssessmentRequest
php artisan make:request StoreVerifikasiAssessmentRequest
```

---

## 🧪 TESTING CHECKLIST

### Unit Tests:
- [ ] PertanyaanAudit relationships
- [ ] SelfAssessment status flow
- [ ] JawabanAssessment persentase calculation
- [ ] VerifikasiAssessment authorization

### Feature Tests:
- [ ] Asesor dapat membuat pertanyaan
- [ ] Asesi dapat membuat self assessment
- [ ] Asesi dapat submit self assessment
- [ ] Asesor dapat verify jawaban submitted
- [ ] Asesor TIDAK dapat verify draft

### Integration Tests:
- [ ] Full flow: Pertanyaan → Self Assessment → Verifikasi
- [ ] Authorization checks
- [ ] Status flow validation

---

## 📝 DOCUMENTATION CHECKLIST

- [ ] API Documentation (jika ada)
- [ ] Database Schema Documentation
- [ ] Business Logic Documentation
- [ ] User Guide untuk Asesor
- [ ] User Guide untuk Asesi

---

## 🎯 SUCCESS CRITERIA

Sistem dianggap **FIXED & READY FOR PRODUCTION** jika:

- ✅ Semua migrations berjalan tanpa error
- ✅ Semua models punya relasi yang benar
- ✅ Alur bisnis dapat diikuti dari awal hingga akhir
- ✅ Tidak bisa create verifikasi tanpa jawaban submitted
- ✅ Data integrity terjaga (FK constraints)
- ✅ Authorization berfungsi dengan benar
- ✅ Persentase dihitung otomatis & akurat
- ✅ Status flow berfungsi: draft → submitted → verified
- ✅ Testing coverage > 80%
- ✅ Dokumentasi lengkap

---

## 📅 TIMELINE ESTIMASI

| Phase | Duration | Start | End |
|-------|----------|-------|-----|
| Database Restructuring | 1-2 jam | Day 1 Morning | Day 1 Late Morning |
| Models & Form Requests | 1-2 jam | Day 1 Late Morning | Day 1 Midday |
| Controllers & Routes | 1-2 jam | Day 1 Midday | Day 1 Late Midday |
| Views & Frontend | 2-3 jam | Day 1 Late Midday | Day 1 Evening |
| Testing & QA | 1-2 jam | Day 2 Morning | Day 2 Midday |
| Documentation | 1 jam | Day 2 Midday | Day 2 Late Midday |
| **TOTAL** | **~8 jam** | - | - |

---

**Status:** 🟢 **READY FOR IMPLEMENTATION**

Semua komponen sudah jelas dan siap untuk dikerjakan. Gunakan checklist ini untuk tracking progress implementasi.

