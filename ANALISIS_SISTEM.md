# ANALISIS MENYELURUH SISTEM JADWAL AUDIT

## 🔴 CRITICAL ISSUES

### 1. **User.php - Typo Import yang Fatal**
**File:** `app/Models/User.php` (Line 5)
```php
use Illuminate\Foundation\Eloqunent\Model;  // ❌ TYPO: "Eloqunent" seharusnya "Eloquent"
```
**Impact:** Autoload error - aplikasi CRASH
**Fix:** Ubah ke `Illuminate\Foundation\Eloquent\Model`

---

### 2. **Route Import Missing**
**File:** `routes/web.php`
**Problem:** Menggunakan `JadwalAuditController` tanpa import
```php
Route::get('/jadwal-audit', [JadwalAuditController::class, 'index'])->name('jadwal-audit.index');
```
**Fix:** Tambahkan di atas file:
```php
use App\Http\Controllers\JadwalAuditController;
```

---

### 3. **Authorization Middleware Salah**
**File:** `app/Http/Requests/StoreJadwalAuditRequest.php` (Line 13)
```php
public function authorize()
{
    return auth()->check() && auth()->user()->role === 'Admin';  // ❌ Harus 'Asesor'
}
```
**Fix:** Ubah ke `'Asesor'` sesuai seeder

---

### 4. **ProgramAudit Model - Typo Field Name**
**File:** `app/Models/ProgramAudit.php` (Line 11)
```php
protected $fillable = ['Standar', 'unit_kerja', 'waktu'];  // ❌ 'unit_kerja' inconsistent case
```
**Problem:** Migration menggunakan `'Unit Kerja'` (camelCase dengan spasi)
**Database Migration:**
```php
$table->string('Unit Kerja')->unique();
```
**Fix:** Konsistensikan ke `unit_kerja` (lowercase)

---

### 5. **Relasi JadwalAudit - Broken Accessor**
**File:** `app/Models/JadwalAudit.php` (Line 21-40)
```php
public function getKetuaAttribute()
{
    return $this->asesors()->wherePivot('posisi', 'ketua')->first();
}
```
**Problem:** Method `getKetuaAttribute()` adalah accessor magic method. Memanggil `$this->asesors()` (query builder) bukan collection method. Harus gunakan `withPivot()` terlebih dahulu.
**Fix:** Ubah ke method biasa atau gunakan collection method

---

### 6. **Double Booking Validation - Race Condition**
**File:** `app/Http/Requests/StoreJadwalAuditRequest.php` (Line 53-62)
```php
$conflicts = \App\Models\User::whereIn('id', $userIds)
    ->whereHas('jadwalAudits', function($q) use ($tanggal) {
        $q->whereDate('waktu_pelaksanaan', $tanggal);
    })->get();
```
**Problem:** 
- Tidak wrapped dalam transaction
- Query condition incomplete - hanya cek keberadaan, bukan waktu detail
- Timezone issue jika server dan DB berbeda
**Impact:** Race condition jika 2 request simultaneous save

---

### 7. **AsesorSeeder - Data Inconsistency**
**File:** `database/seeders/AsesorSeeder.php` (Line 33-42)
```php
User::create([
    'nama' => 'Administrator',
    'username' => 'admin',
    'password' => Hash::make('asesor123'),
    'npp' => 'asesor001',
    'unit_kerja' => 'Administration',
    'role' => 'asesor'  // ❌ Seharusnya 'Asesor' (capital A)
]);
```
**Problem:** Inconsistent casing dengan seeder asesor lainnya
**Impact:** Admin tidak bisa akses scope `asesor()`

---

## 🟠 MAJOR ISSUES

### 8. **JadwalAuditController - Missing Route Binding**
**File:** `app/Http/Controllers/JadwalAuditController.php`
```php
public function show($id)
{
    $jadwal = JadwalAudit::with(['programAudit', 'asesors'])
                ->findOrFail($id);
}
```
**Fix:** Gunakan Route Model Binding untuk cleaner code:
```php
public function show(JadwalAudit $jadwal)
{
    $jadwal->load(['programAudit', 'asesors']);
}
```

---

### 9. **StoreJadwalAuditRequest - Missing Import**
**File:** `app/Http/Requests/StoreJadwalAuditRequest.php`
**Problem:** Menggunakan `\App\Models\User` full namespace, tapi seharusnya import di atas file

---

### 10. **Frontend - No AJAX Implementation**
**File:** `resources/js/popup.js` (Line 60-75)
```javascript
/*
fetch('/jadwal', {
  method: 'POST',
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  },
  body: data
}).then(r => r.json()).then(res => {
  // update table or show toast
});
*/
```
**Problem:** Commented out - tidak ada implementasi real AJAX
**Impact:** Form tidak benar-benar menyimpan data

---

### 11. **Frontend - Missing Ketua Selection Logic**
**File:** `resources/views/asesor/jadwal/popup-jadwal.blade.php`
**Problem:** Tidak ada button/flow untuk memilih Ketua Tim secara terpisah
- Hanya ada button "Anggota" untuk field Tim Asesor
- Field Ketua hanya text input biasa
**Expected:** Ketua harus dipilih dari dialog radiobutton, bukan text input

---

### 12. **Frontend - API Endpoint Not Called**
**File:** `resources/js/popup.js`
**Problem:** Tidak ada call ke `/api/asesor/available` untuk fetch daftar asesor yang available
**Expected:** Saat date dipilih, fetch available asesor

---

### 13. **API Response Format Inconsistency**
**File:** `app/Http/Controllers/Api/AsesorController.php`
```php
return response()->json([
    'success' => true,
    'data' => $asesors
]);
```
**Problem:** Custom format, baiknya gunakan ResourceCollection atau standar HTTP response

---

### 14. **ProgramAudit Tidak Ada Controller & Views**
**Problem:** 
- Model ProgramAudit ada, tapi tidak ada CRUD controller
- Tidak ada form untuk create Program Audit
- Flow permintaan user: "Asesor membuat Program Audit terlebih dahulu"
**Impact:** Tidak bisa create Program Audit dari UI

---

### 15. **Layout Routing Issues**
**File:** `routes/web.php`
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/jadwal-audit', [JadwalAuditController::class, 'index'])->name('jadwal-audit.index');
```
**Problem:** 
- Tidak ada route untuk dashboard
- Tidak ada view override untuk role-based layout
- User dengan role 'asesor' harus ke `resources/views/asesor/` tapi tidak ada routing logic

---

## 🟡 MODERATE ISSUES

### 16. **User Model - Scope Logic Error**
**File:** `app/Models/User.php` (Line 24-34)
```php
public function scopeAvailableOnDate($query, $tanggal, $exceptJadwalId = null)
{
    $query->whereDoesntHave('jadwalAudits', function($q) use ($tanggal, $exceptJadwalId) {
        $q->whereDate('waktu_pelaksanaan', $tanggal);
```
**Problem:** 
- Hanya cek keberadaan jadwal di tanggal, tidak cek overlap waktu detail
- Jika jadwal pukul 09:00-11:00 dan 14:00-16:00 di hari yang sama, keduanya tercegah padahal bisa parallel
**Better:** Cek waktu overlap, bukan hanya tanggal

---

### 17. **Timezone Handling Missing**
**Files:** Migration, Models, Controller
**Problem:** 
- `waktu_pelaksanaan` casting datetime, tapi tidak eksplisit timezone
- Seeder tidak ada timezone config
**Risk:** Mismatch antara client time dan server time

---

### 18. **Response Format Inconsistency**
**File:** `app/Http/Controllers/JadwalAuditController.php`
```php
return response()->json([
    'success' => true,
    'message' => 'Jadwal audit berhasil dibuat',
    'data' => $jadwal
]);
```
vs Standard HTTP:
```php
return response($jadwal, 201);
```
**Issue:** Mix custom format dengan HTTP standard

---

### 19. **No Edit/Update Functionality**
**Problem:** 
- Route hanya POST (create) dan DELETE
- Tidak ada PUT/PATCH untuk update
- Tidak ada form edit
**Impact:** Jadwal tidak bisa diubah setelah dibuat

---

### 20. **Validation - Empty Anggota Not Handled**
**File:** `app/Http/Requests/StoreJadwalAuditRequest.php` (Line 19)
```php
'anggota_ids' => 'nullable|array',
```
**Problem:** 
- `nullable` berarti boleh null atau tidak ada field
- Tapi business logic mungkin memerlukan minimal 1 anggota

---

## 🔵 MINOR ISSUES & BEST PRACTICES

### 21. **Missing Pagination Metadata**
**File:** `app/Http/Controllers/JadwalAuditController.php`
```php
$jadwals = JadwalAudit::with(['programAudit', 'asesors'])
            ->orderBy('waktu_pelaksanaan', 'desc')
            ->paginate(10);
```
**Suggestion:** Tambahkan query builder untuk efficient pagination

---

### 22. **No Soft Delete**
**Problem:** Delete jadwal permanent - tidak ada audit trail
**Suggestion:** Tambahkan SoftDeletes trait

---

### 23. **No Logging**
**Problem:** Tidak ada log kapan jadwal dibuat/diubah/dihapus siapa
**Suggestion:** Gunakan Laravel audit atau log manually

---

### 24. **Frontend - Empty State Not Handled**
**File:** `resources/views/asesor/jadwal/index.blade.php`
**Problem:** 
- Hardcoded example row
- Tidak ada handling jika jadwal kosong
- Table body `#jadwal-table-body` kosong

---

### 25. **Frontend - No Loading State**
**Problem:** Saat fetch asesor, tidak ada spinner/loading indicator

---

### 26. **Frontend - Error Handling Missing**
**File:** `resources/js/popup.js`
**Problem:** Commented fetch code tidak ada error handling

---

### 27. **Type Hinting Missing**
**File:** `app/Services/JadwalAuditService.php`
```php
public function createJadwal(array $data)
{
    // no return type hint
}
```
**Suggestion:** Tambahkan return type hint `: JadwalAudit`

---

### 28. **No API Documentation**
**Problem:** API routes tidak ada dokumentasi (OpenAPI/Swagger)

---

### 29. **Test Coverage Missing**
**Problem:** Tidak ada unit test dan feature test

---

### 30. **Database Seeding Issue**
**File:** `database/seeders/DatabaseSeeder.php`
```php
User::factory()->create([
    'name' => 'Test User',
```
**Problem:** 
- Menggunakan 'name' tapi model User pakai 'nama'
- Tidak call AsesorSeeder
**Fix:** Uncomment dan call AsesorSeeder

---

## SUMMARY OF FIXES REQUIRED

| Priority | Count | Category |
|----------|-------|----------|
| 🔴 Critical | 7 | Fatal errors, app crash |
| 🟠 Major | 9 | Core functionality broken |
| 🟡 Moderate | 5 | Logic errors, edge cases |
| 🔵 Minor | 9 | Best practices, improvements |

**Total Issues Found:** 30

---

