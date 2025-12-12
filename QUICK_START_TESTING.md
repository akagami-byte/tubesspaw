# 🚀 QUICK START GUIDE - TESTING ALUR AUDIT

## 🔐 Test Accounts

### Asesor (Pembuat Program & Pertanyaan & Jadwal & Verifikasi)
```
Username: asesor1
Password: password123
Role: Asesor
```

### Asesi (Pengisi Self Assessment)
```
Username: asesi1
Password: password123
Role: Asesi
```

---

## 📝 ALUR TESTING LENGKAP

### STEP 1: LOGIN SEBAGAI ASESOR
1. Go to `/login`
2. Username: `asesor1` / Password: `password123`
3. Login success → redirect to `/dashboard`

### STEP 2: BUAT PROGRAM AUDIT (Asesor)
1. Go to `/program-audit`
2. Click "Tambah Program Audit"
3. Form:
   - Standar: `27001`
   - Unit Kerja: `HR` (unique)
   - Tahun: `2025`
4. Click "Simpan"
5. ✅ Verify: Program created & listed

### STEP 3: BUAT PERTANYAAN (Asesor)
1. From program list, click program yang baru dibuat
2. Go to `/program-audit/{program}/pertanyaan`
3. Click "Tambah Pertanyaan"
4. Form:
   - Pertanyaan: "Apakah rekrutmen sudah sesuai prosedur?"
   - Target: `80` (apa yang diharapkan)
   - Catatan: "Periksa dokumen HR"
   - Status: `aktif`
5. Click "Simpan"
6. ✅ Verify: Pertanyaan listed dengan target

### STEP 4: BUAT JADWAL AUDIT (Asesor)
1. Go to `/jadwal-audit`
2. Click "Tambah Jadwal"
3. Form:
   - Program: Select program yang baru dibuat
   - Unit Kerja: `HR`
   - Jadwal: Pick date/time
   - Deskripsi: "Audit self assessment"
4. Click "Simpan"
5. Add Tim Asesor:
   - Ketua: asesor1
   - Anggota: (optional)
6. ✅ Verify: Jadwal created

### STEP 5: LOGIN SEBAGAI ASESI
1. Logout dari asesor1
2. Go to `/login`
3. Username: `asesi1` / Password: `password123`
4. Login success

### STEP 6: LIHAT SELF ASSESSMENT (Asesi)
1. Go to `/self-assessment`
2. ✅ Verify: List audit yang ditugaskan
3. Should see jadwal audit yang baru dibuat
4. Status: `draft`

### STEP 7: ISI JAWABAN (Asesi)
1. From list, click "Isi Jawaban"
2. View pertanyaan yang dibuat asesor
3. Form - untuk setiap pertanyaan:
   - Target (dari asesor): 80
   - Realisasi (jawaban asesi): Enter value (e.g., 75)
   - Catatan: "Sudah sesuai prosedur"
4. Click "Simpan Jawaban"
5. ✅ Verify: Jawaban tersimpan (AJAX - no refresh)

### STEP 8: SUBMIT ASSESSMENT (Asesi)
1. Click "Submit Assessment"
2. Confirm dialog
3. ✅ Verify: Status berubah jadi `submitted`
4. ✅ Verify: Tombol "Simpan" & "Submit" hilang (readonly)

### STEP 9: LOGIN KEMBALI SEBAGAI ASESOR
1. Logout dari asesi1
2. Login kembali: asesor1 / password123

### STEP 10: LIHAT VERIFIKASI (Asesor)
1. Go to `/verifikasi`
2. ✅ Verify: List jawaban asesi yang sudah submitted
3. Show: asesi name, program, pertanyaan, target, realisasi, %

### STEP 11: VERIFIKASI JAWABAN (Asesor)
1. Click "Isi Verifikasi" atau "Lihat" pada row
2. Form - untuk setiap jawaban:
   - Target: 80
   - Realisasi: 75
   - Persentase: 93%
   - Status Verifikasi: Radio (Lulus / Tidak Lulus)
   - Catatan: "Good compliance"
3. Click "Simpan Verifikasi"
4. ✅ Verify: Verifikasi tersimpan (AJAX)
5. ✅ Verify: Self Assessment status → `verified`

### STEP 12: LIHAT HASIL VERIFIKASI (Asesi atau Asesor)
1. Go to `/verifikasi/{verifikasi_id}`
2. ✅ Verify: Semua detail terlihat
3. Show: Status (Lulus/Tidak Lulus)
4. Show: Catatan verifikasi
5. Show: Jawaban asesi

---

## 🔍 CHECKLIST - ALUR BISNIS WORKING

- [ ] **Data Consistency**
  - [ ] Pertanyaan ID → ke ProgramAudit (FK works)
  - [ ] Jawaban Assessment → ke Pertanyaan (FK works)
  - [ ] Self Assessment → ke Jadwal & Asesi (FK works)
  - [ ] Verifikasi → ke Jawaban Assessment (FK works)

- [ ] **Authorization (Role-based)**
  - [ ] Asesor BISA akses `/program-audit`
  - [ ] Asesi TIDAK bisa akses `/program-audit` (403)
  - [ ] Asesi BISA akses `/self-assessment`
  - [ ] Asesor TIDAK bisa akses `/self-assessment` (403)
  - [ ] Only pembuat program bisa delete pertanyaan

- [ ] **Status Flow**
  - [ ] Self Assessment: draft → submitted → verified
  - [ ] Tidak bisa edit jawaban setelah submitted
  - [ ] Tidak bisa submit 2x
  - [ ] Verifikasi hanya possible jika submitted

- [ ] **Data Validation**
  - [ ] Target harus 1-100
  - [ ] Realisasi harus 0-100
  - [ ] Persentase auto-calculated (realisasi/target * 100)
  - [ ] Tidak bisa create duplikat (unique constraints)

- [ ] **Relationships**
  - [ ] Asesor bisa lihat semua program yang dibuat
  - [ ] Asesi bisa lihat hanya self assessment untuk jadwal mereka
  - [ ] Verifikasi linked properly ke jawaban
  - [ ] Perhitungan persentase akurat

---

## 🐛 TROUBLESHOOTING

### Issue: 403 Forbidden
**Cause**: Role tidak sesuai atau middleware error
**Solution**: 
- Check `Auth::user()->role`
- Verify middleware registered di `bootstrap/app.php`

### Issue: Foreign Key Constraint Error
**Cause**: Data referential integrity
**Solution**:
- Pastikan program exist sebelum buat pertanyaan
- Pastikan jadwal exist sebelum buat assessment

### Issue: AJAX tidak bekerja
**Cause**: CSRF token missing atau JS error
**Solution**:
- Check browser console for errors
- Verify form has `@csrf`

### Issue: Pertanyaan tidak muncul saat isi jawaban
**Cause**: Status bukan 'aktif'
**Solution**:
- Check pertanyaan status di database
- Ensure query filter `where('status', 'aktif')`

---

## 📊 DATABASE QUERIES - VERIFY DATA

### Check Program Audit
```sql
SELECT id, created_by, unit_kerja, tahun, status FROM program_audit;
```

### Check Pertanyaan
```sql
SELECT id, program_audit_id, pertanyaan, target, status FROM pertanyaan_audit;
```

### Check Self Assessment
```sql
SELECT id, jadwal_audit_id, asesi_id, status, submitted_at FROM self_assessment;
```

### Check Jawaban Assessment
```sql
SELECT id, self_assessment_id, pertanyaan_audit_id, realisasi FROM jawaban_assessment;
```

### Check Verifikasi
```sql
SELECT id, jawaban_assessment_id, verified_by, target, realisasi, persentase, status, verified_at FROM verifikasi_audit;
```

---

## 🔧 USEFUL ARTISAN COMMANDS

```bash
# Fresh database
php artisan migrate:fresh --seed

# View routes
php artisan route:list | grep -E "(verifikasi|self-assessment|pertanyaan)"

# Tinker (interactive shell)
php artisan tinker
> User::find(1)->programAuditsBuat;
> SelfAssessment::first()->load('jawabanAssessments.pertanyaanAudit');

# Clear cache
php artisan cache:clear
php artisan route:clear
```

---

## ✅ SUCCESS INDICATORS

✅ Alur sempurna ketika:
1. Asesor bisa buat Pertanyaan dengan TARGET ✓
2. Asesi melihat semua pertanyaan di form ✓
3. Asesi bisa isi REALISASI ✓
4. Asesi bisa SUBMIT ✓
5. Status berubah ke SUBMITTED ✓
6. Asesor bisa VERIFIKASI berdasarkan jawaban ✓
7. Verifikasi TERSIMPAN dengan status (Lulus/Tidak) ✓
8. Semua FK & relasi KONSISTEN ✓
9. Tidak ada ERROR di terminal/console ✓
10. Alur bisa diulang untuk asesi/jadwal lain ✓

---

## 📌 NOTES

- Jika ada error, check `storage/logs/laravel.log`
- Jika migrate error, coba `php artisan migrate:fresh`
- Jika controller tidak load, coba `php artisan cache:clear`
- Test dengan Chrome DevTools F12 Network tab untuk debug AJAX
