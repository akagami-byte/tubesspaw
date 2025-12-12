# 📊 PERBANDINGAN: STRUKTUR SEKARANG vs STRUKTUR YANG BENAR

---

## 🔴 MASALAH #1: Verifikasi Audit

### ❌ STRUKTUR SAAT INI (SALAH)

```php
// Migration
Schema::create('verifikasi_audit', function (Blueprint $table) {
    $table->id();
    $table->string('judul');              // ❌ String biasa, bukan relasi
    $table->string('unit_kerja');         // ❌ String biasa, bukan FK
    $table->string('area')->nullable();
    $table->integer('target');            // ❌ Hardcoded, tidak relasi
    $table->integer('realisasi');         // ❌ Hardcoded, tidak relasi
    $table->integer('persentase');
    $table->string('status')->default('belum');
    $table->timestamps();
});

// Model
class VerifikasiAudit extends Model {
    protected $fillable = [
        'judul', 'unit_kerja', 'area', 'target', 'realisasi', 'persentase', 'status'
    ];
    // ❌ TIDAK ADA RELASI KE JAWABAN ASESI
    // ❌ TIDAK ADA RELASI KE PERTANYAAN
}

// Controller - BISA MEMBUAT TANPA JAWABAN ASESI!
public function store(Request $request) {
    $data = $request->validate([
        'judul' => 'required',
        'target' => 'required|integer',
        'realisasi' => 'required|integer',  // ❌ Input langsung, tidak dari asesi
    ]);
    
    VerifikasiAudit::create($data);  // ❌ Bisa create kapan saja!
}
```

**MASALAH:**
```
❌ Asesor bisa buat Verifikasi KAPAN SAJA
❌ Asesi TIDAK PERLU isi apapun
❌ Data target & realisasi BISA SEMBARANGAN
❌ TIDAK BISA TRACK siapa Asesi yang menjawab
❌ TIDAK BISA TRACK siapa Asesor yang verifikasi
❌ Database TIDAK KONSISTEN dengan alur bisnis
```

---

### ✅ STRUKTUR YANG BENAR

```php
// Migration 1: Pertanyaan (dari Asesor, punya TARGET)
Schema::create('pertanyaan_audit', function (Blueprint $table) {
    $table->id();
    $table->foreignId('program_audit_id')->constrained()->onDelete('cascade');
    $table->foreignId('asesor_id')->constrained('users')->onDelete('cascade');
    $table->string('pertanyaan');
    $table->integer('target');  // ✅ TARGET disimpan saat buat pertanyaan
    $table->timestamps();
});

// Migration 2: Self Assessment (tracking submission asesi)
Schema::create('self_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('jadwal_audit_id')->constrained();
    $table->foreignId('asesi_id')->constrained('users');
    $table->enum('status', ['draft', 'submitted', 'verified']);
    $table->dateTime('submitted_at')->nullable();  // ✅ Track kapan submit
    $table->timestamps();
});

// Migration 3: Jawaban (dari Asesi, punya REALISASI)
Schema::create('jawaban_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('self_assessment_id')->constrained();
    $table->foreignId('pertanyaan_id')->constrained('pertanyaan_audit');
    $table->integer('realisasi');  // ✅ REALISASI dari asesi
    $table->timestamps();
});

// Migration 4: Verifikasi (relasi ke jawaban, hasil dari asesor)
Schema::create('verifikasi_assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('jawaban_assessment_id')->constrained();  // ✅ FK ke jawaban
    $table->foreignId('asesor_id')->constrained('users');       // ✅ FK ke asesor
    $table->foreignId('jadwal_audit_id')->constrained();
    $table->enum('status', ['belum', 'lulus', 'tidak']);
    $table->text('catatan')->nullable();
    $table->dateTime('verified_at')->nullable();  // ✅ Track kapan verified
    $table->timestamps();
});

// Model
class VerifikasiAssessment extends Model {
    public function jawabanAssessment() {
        return $this->belongsTo(JawabanAssessment::class);
    }
    
    public function asesor() {
        return $this->belongsTo(User::class, 'asesor_id');  // ✅ Asesor yang verifikasi
    }
}

// Controller - HANYA BISA VERIFIKASI JAWABAN YANG SUBMITTED
public function verify(StoreVerifikasiAssessmentRequest $request) {
    // ✅ Validasi: Jawaban harus dari self_assessment yang status='submitted'
    $jawaban = JawabanAssessment::find($request->jawaban_assessment_id);
    
    if ($jawaban->selfAssessment->status !== 'submitted') {
        return response()->json([
            'error' => 'Hanya bisa verifikasi self assessment yang sudah di-submit'
        ], 422);
    }
    
    // ✅ Buat verifikasi (relasi ke jawaban yang ada)
    VerifikasiAssessment::create([
        'jawaban_assessment_id' => $jawaban->id,
        'asesor_id' => auth()->id(),
        'status' => $request->status,
        'verified_at' => now(),
    ]);
}
```

**KEUNTUNGAN:**
```
✅ Verifikasi HANYA bisa dibuat setelah Asesi submit
✅ Dapat TRACK siapa Asesi yang menjawab
✅ Dapat TRACK siapa Asesor yang verifikasi
✅ Target & Realisasi KONSISTEN dari database
✅ Tidak ada data sembarangan
✅ Alur bisnis terjaga dengan baik
```

---

## 🔴 MASALAH #2: Tidak Ada Pertanyaan

### ❌ SAAT INI
```
Program Audit ────→ Jadwal Audit ────→ Verifikasi ❌
                                            ↓
                                    (Apa yg diverifikasi?)
                                    (Tidak ada pertanyaan!)
```

### ✅ YANG BENAR
```
Program Audit ────→ Pertanyaan (TARGET) ────→ Jadwal Audit
                         ↓
                    Self Assessment (REALISASI)
                         ↓
                    Verifikasi (Target vs Realisasi)
```

---

## 🔴 MASALAH #3: Tidak Ada Self Assessment

### ❌ SAAT INI
```
Asesor membuat:
1. Program Audit ✅
2. Jadwal Audit ✅
3. Langsung Verifikasi ❌❌❌ (tapi tidak ada jawaban!)

Asesi tidak bisa:
- Tahu ada audit
- Isi jawaban
- Submit
```

### ✅ YANG BENAR
```
Asesor membuat:
1. Program Audit ✅
2. Pertanyaan ✅
3. Jadwal Audit ✅

Asesi bisa:
1. Lihat jadwal audit untuk unit kerja mereka ✅
2. Mulai self assessment (status='draft') ✅
3. Isi jawaban per pertanyaan ✅
4. Submit (status='submitted') ✅

Asesor baru bisa:
5. Verifikasi jawaban ✅
```

---

## 📋 DETAIL PERBANDINGAN: ALUR DATA

### SAAT INI (BROKEN)
```
┌─────────────────────────────────────┐
│ Asesor Input Verifikasi             │
│ - judul: "Keamanan"                 │
│ - unit_kerja: "IT"                  │
│ - target: 80 (input manual!)        │
│ - realisasi: 60 (input manual!)     │
│ - status: 'belum'                   │
└──────────────┬──────────────────────┘
               │
               ▼
        ┌──────────────┐
        │verifikasi_   │
        │audit table   │
        └──────────────┘
               │
        (Tapi dari mana target 80?)
        (Tapi dari mana realisasi 60?)
        (Siapa yang submit?)
        ❌❌❌ DATA TIDAK KONSISTEN!
```

### YANG BENAR
```
1. ASESOR INPUT PERTANYAAN
   ┌──────────────────────────┐
   │ Pertanyaan: "% Keamanan" │
   │ Target: 80               │
   └──────────┬───────────────┘
              │
              ▼
        pertanyaan_audit table

2. ASESI ISI JAWABAN
   ┌──────────────────────────┐
   │ Self Assessment: DRAFT   │
   │ ─ Realisasi: 60          │
   │ ─ Bukti: [deskripsi]     │
   └──────────┬───────────────┘
              │
              ▼
        jawaban_assessment table
              
   (Asesi submit)
              │
              ▼
        self_assessment -> status='submitted'

3. ASESOR VERIFIKASI
   ┌─────────────────────────────────┐
   │ Verifikasi Jawaban              │
   │ ─ Target: 80 (dari pertanyaan)  │
   │ ─ Realisasi: 60 (dari jawaban)  │
   │ ─ Status: 'lulus' / 'tidak'     │
   │ ─ Catatan: "..."                │
   └──────────┬──────────────────────┘
              │
              ▼
        verifikasi_assessments table
        
✅✅✅ DATA KONSISTEN & TERUJI
```

---

## 🔐 VALIDASI BISNIS: YANG SEHARUSNYA ADA

### SAAT INI (TIDAK ADA)
```php
// Tidak ada validasi sama sekali!

// Ini DIBOLEHKAN (tapi SALAH):
✅ Asesor buat Verifikasi tanpa ada Pertanyaan
✅ Asesor buat Verifikasi tanpa ada Jadwal  
✅ Asesor buat Verifikasi tanpa Asesi submit
✅ Multiple Verifikasi untuk hal yang sama
```

### YANG BENAR (HARUS DITAMBAH)
```php
// VALIDASI: Sebelum Asesor buat Pertanyaan
✅ Program harus sudah ada
✅ Asesor harus yang membuat program ini
✅ Target harus 0-100

// VALIDASI: Sebelum Asesi isi Self Assessment
✅ Jadwal Audit harus untuk unit kerja asesi
✅ Pertanyaan-pertanyaan harus sudah ada
✅ Status harus 'draft' untuk edit

// VALIDASI: Sebelum Asesi submit Self Assessment
✅ Semua pertanyaan harus dijawab
✅ Realisasi harus 0-100

// VALIDASI: Sebelum Asesor verifikasi
✅ Self Assessment harus status 'submitted'
✅ Asesor harus ada di jadwal_audit_asesor untuk jadwal ini
✅ Verifikasi belum pernah dibuat untuk jawaban ini
```

---

## 📊 TABEL PERBANDINGAN: FITUR

| Fitur | Saat Ini ❌ | Seharusnya ✅ |
|-------|----------|-------------|
| Pertanyaan dengan TARGET | ❌ Tidak ada | ✅ Ada di pertanyaan_audit |
| Asesi isi REALISASI | ❌ Tidak ada | ✅ Ada di jawaban_assessments |
| Tracking submission asesi | ❌ Tidak ada | ✅ Ada di self_assessments.submitted_at |
| Tracking verifikasi asesor | ❌ Tidak ada | ✅ Ada di verifikasi_assessments.verified_at |
| Hubungan Verifikasi ↔ Jawaban | ❌ Tidak ada | ✅ FK ke jawaban_assessments |
| Hubungan Verifikasi ↔ Asesor | ❌ Tidak ada | ✅ FK ke users |
| Validasi: Hanya verified submit | ❌ Tidak ada | ✅ Ada di controller |
| Validasi: Asesor di jadwal | ❌ Tidak ada | ✅ Ada di controller |
| Status flow | ❌ Hardcoded | ✅ Enum di migration |
| Audit trail lengkap | ❌ Tidak ada | ✅ Lengkap |

---

## 🎯 IMPACT ANALISIS

### JIKA TIDAK DIPERBAIKI: KONSEKUENSI

```
SKENARIO BURUK:
1. Asesor A membuat Program Audit untuk IT
2. Asesor B langsung membuat "Verifikasi" dengan data sembarangan
3. Asesi belum tahu ada audit apa
4. Asesi belum pernah submit jawaban
5. Verifikasi "sudah ada" tapi tidak berarti apa-apa
6. Laporan auditor tidak akurat

MASALAH:
❌ Audit trail tidak jelas
❌ Accountability tidak ada
❌ Data integrity rusak
❌ Laporan tidak valid
❌ Sistem tidak bisa dipercaya untuk keputusan bisnis
```

### JIKA DIPERBAIKI: MANFAAT

```
SKENARIO BAGUS:
1. Asesor A membuat Program Audit untuk IT
2. Asesor A membuat Pertanyaan dengan TARGET
3. Asesor A membuat Jadwal Audit
4. Asesi mendapat notifikasi → Mulai Self Assessment
5. Asesi isi jawaban setiap pertanyaan (REALISASI)
6. Asesi submit self assessment
7. Asesor A baru bisa verifikasi
8. Verifikasi membandingkan TARGET vs REALISASI
9. Sistem generate laporan otomatis yang akurat

MANFAAT:
✅ Alur bisnis jelas & terukur
✅ Accountability penuh
✅ Data integrity terjaga
✅ Laporan valid & trusted
✅ Mudah audit & compliance
✅ Mudah expand feature
```

---

## 🚀 KESIMPULAN

**Status:** 🔴 CRITICAL - Harus diperbaiki

**Waktu Perbaikan:** ~6-8 jam implementasi

**Kompleksitas:** Medium (perubahan database structure, tapi sudah jelas arah perbaikannya)

**ROI:** Sangat Tinggi - Sistem akan menjadi proper & trustworthy

Siap untuk mulai implementasi?

