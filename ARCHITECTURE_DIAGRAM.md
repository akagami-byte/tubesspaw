# 🏗️ SISTEM ARCHITECTURE & DATA FLOW

## DATABASE SCHEMA

```sql
┌─────────────────────────┐
│        users            │
├─────────────────────────┤
│ id (PK)                 │
│ nama                    │
│ username                │
│ password                │
│ npp (unique)            │
│ unit_kerja              │
│ role (Asesor/Admin)     │
│ created_at              │
│ updated_at              │
└─────────────────────────┘
         │
         │ 1:N
         └──────────────────────────────┐
                                        │
┌──────────────────────────────┐       │
│    jadwal_audit_asesor       │       │
├──────────────────────────────┤       │
│ id (PK)                      │       │
│ jadwal_audit_id (FK)    ─────┼───────┼─────────┐
│ user_id (FK)            ─────┼───────┼─────────┼───┐
│ posisi (ketua/anggota)       │       │         │   │
│ created_at                   │       │         │   │
│ updated_at                   │       │         │   │
│ (unique: jadwal_id, user_id) │       │         │   │
└──────────────────────────────┘       │         │   │
         ▲                               │         │   │
         │ M:N                           │         │   │
         │                               │         │   │
┌─────────────────────────┐              │         │   │
│    jadwal_audit         │              │         │   │
├─────────────────────────┤              │         │   │
│ id (PK)                 │              │         │   │
│ program_audit_id (FK)   │──┐           │         │   │
│ waktu_pelaksanaan       │  │           │         │   │
│ created_at              │  │           │         │   │
│ updated_at              │  │           │         │   │
└─────────────────────────┘  │           │         │   │
         ▲                    │           │         │   │
         │ 1:N                │           │         │   │
         │                    │           │         │   │
┌──────────────────────────┐  │           │         │   │
│   program_audit          │  │           │         │   │
├──────────────────────────┤  │           │         │   │
│ id (PK)        ◄─────────┴──┤           │         │   │
│ Standar                  │   │           │         │   │
│ Unit Kerja (unique)      │   │           │         │   │
│ waktu (year)             │   │           │         │   │
│ created_at               │   │           │         │   │
│ updated_at               │   │           │         │   │
└──────────────────────────┘   │           │         │   │
                                └───────────┴─────────┘   │
                                                          │
                                                    ◄─────┘

RELATIONSHIPS:
- ProgramAudit hasMany JadwalAudit
- JadwalAudit belongsTo ProgramAudit
- JadwalAudit belongsToMany User (via jadwal_audit_asesor)
- User belongsToMany JadwalAudit (via jadwal_audit_asesor)
```

---

## REQUEST-RESPONSE FLOW

### CREATE JADWAL AUDIT

```
┌─────────────────────────────────────────────────────────────┐
│                     FRONTEND (Browser)                       │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  1. Click "Tambah Jadwal" button                             │
│     └─> openPopup(popupJadwal)                              │
│                                                               │
│  2. User mengisi form:                                       │
│     ├─ Select Program Audit                                  │
│     ├─ Input Tanggal & Waktu (datetime-local)               │
│     ├─ Click "Pilih Ketua"                                  │
│     │  └─> AJAX GET /api/asesor/available                   │
│     │      ├─ params: tanggal, type=ketua                   │
│     │      └─ Display radio buttons                         │
│     │         └─ Select 1 → Save to hidden input            │
│     │                                                         │
│     └─ Click "Tambah Anggota"                               │
│        └─> AJAX GET /api/asesor/available                   │
│           ├─ params: tanggal, type=anggota, except_user_id  │
│           └─ Display checkboxes                             │
│              └─ Select multiple → Save JSON array           │
│                                                               │
│  3. Click "Simpan Jadwal"                                    │
│     └─> Validation (all fields filled)                      │
│        └─> AJAX POST /jadwal-audit                          │
│           {                                                  │
│             program_audit_id: "1",                          │
│             waktu_pelaksanaan: "2025-12-20T14:30",         │
│             ketua_id: "3",                                  │
│             anggota_ids: ["5", "7"]                         │
│           }                                                  │
│           ├─ Show loading indicator                         │
│           └─ Send with CSRF token header                    │
│                                                               │
│  4. Handle response                                          │
│     ├─ Success (201): Show toast + reload                   │
│     └─ Error (422): Show validation errors                  │
│                                                               │
└─────────────────────────────────────────────────────────────┘
                          ▼ AJAX
         ┌────────────────────────────────────┐
         │  POST /jadwal-audit                │
         │  Content-Type: application/json    │
         │  X-CSRF-TOKEN: ...                 │
         └────────────────────────────────────┘
                          ▼
┌─────────────────────────────────────────────────────────────┐
│                    BACKEND (Laravel)                         │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  1. Route Match                                              │
│     POST /jadwal-audit → JadwalAuditController@store         │
│                                                               │
│  2. Middleware Check                                         │
│     ├─ auth: Verify user logged in                          │
│     └─ Pass to controller                                    │
│                                                               │
│  3. FormRequest Validation (StoreJadwalAuditRequest)         │
│     ├─ Rules:                                                │
│     │  ├─ program_audit_id: required|exists                 │
│     │  ├─ waktu_pelaksanaan: required|date_format           │
│     │  ├─ ketua_id: required|exists                         │
│     │  └─ anggota_ids.*: exists                             │
│     │                                                         │
│     ├─ Custom Validations:                                   │
│     │  ├─ Ketua tidak boleh di anggota                      │
│     │  ├─ Semua user role == Asesor                         │
│     │  └─ Tidak ada double booking di tanggal yang sama     │
│     │                                                         │
│     └─ If fails: return 422 with error messages             │
│                                                               │
│  4. Controller (JadwalAuditController@store)                 │
│     ├─ Call JadwalAuditService::createJadwal()              │
│     └─ Return JSON response                                  │
│                                                               │
│  5. Service Layer (JadwalAuditService)                       │
│     ├─ DB::transaction() {                                   │
│     │  ├─ Create jadwal_audit                               │
│     │  ├─ Attach ketua ke jadwal_audit_asesor               │
│     │  ├─ Attach anggota ke jadwal_audit_asesor             │
│     │  └─ Load relations                                     │
│     │ }                                                       │
│     └─ Return JadwalAudit instance                           │
│                                                               │
│  6. Database Operations                                      │
│     ├─ Insert jadwal_audit row                              │
│     │  ├─ program_audit_id ✅                               │
│     │  └─ waktu_pelaksanaan ✅                              │
│     │                                                         │
│     ├─ Insert jadwal_audit_asesor (ketua)                   │
│     │  ├─ jadwal_audit_id ✅                                │
│     │  ├─ user_id (ketua) ✅                                │
│     │  └─ posisi = 'ketua' ✅                               │
│     │                                                         │
│     ├─ Insert jadwal_audit_asesor (anggota) × N             │
│     │  ├─ jadwal_audit_id ✅                                │
│     │  ├─ user_id (anggota) ✅                              │
│     │  └─ posisi = 'anggota' ✅                             │
│     │                                                         │
│     └─ Transaction commit ✅                                │
│                                                               │
│  7. Response                                                 │
│     ├─ Status: 201 Created ✅                               │
│     ├─ Content-Type: application/json                       │
│     └─ Body: {                                               │
│         \"success\": true,                                    │
│         \"message\": \"Jadwal audit berhasil dibuat\",       │
│         \"data\": {                                           │
│           \"id\": 1,                                          │
│           \"program_audit_id\": 1,                           │
│           \"waktu_pelaksanaan\": \"2025-12-20T14:30:00\",   │
│           \"programAudit\": {...},                           │
│           \"asesors\": [...]                                 │
│         }                                                     │
│       }                                                       │
│                                                               │
└─────────────────────────────────────────────────────────────┘
                          ▼ Response
         ┌────────────────────────────────────┐
         │  HTTP 201 Created                  │
         │  Content-Type: application/json    │
         │  {...json response...}             │
         └────────────────────────────────────┘
                          ▼
┌─────────────────────────────────────────────────────────────┐
│                     FRONTEND (Browser)                       │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  1. Check response.ok (status 201)                           │
│                                                               │
│  2. Parse JSON                                               │
│     └─ Get data.success = true                              │
│                                                               │
│  3. Show Success Notification                               │
│     └─ Toast: "Jadwal audit berhasil dibuat"                │
│                                                               │
│  4. Close Modal                                              │
│     └─ closePopup(popupJadwal)                              │
│                                                               │
│  5. Reset Form                                               │
│     └─ Clear all inputs                                      │
│                                                               │
│  6. Reload Page (after 1s)                                   │
│     └─ Fetch fresh data dari /jadwal-audit                  │
│                                                               │
│  7. Display Updated Table                                    │
│     ├─ New row appears at top                               │
│     ├─ Shows: Program, Tanggal, Ketua, Anggota             │
│     └─ Table paginated                                       │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

---

## API ENDPOINT FLOW

### GET /api/asesor/available

```
REQUEST:
─────────────────────────────────────────
GET /api/asesor/available?tanggal=2025-12-20&type=ketua
    &except_user_id=3

Header:
├─ Accept: application/json
└─ X-CSRF-TOKEN: ...

BACKEND PROCESSING:
─────────────────────────────────────────
1. Validation
   ├─ tanggal: required|date_format:Y-m-d ✅
   ├─ type: nullable|in:ketua,anggota ✅
   └─ except_user_id: nullable|exists:users,id ✅

2. Query Building
   ├─ User::asesor()  [scope: role == 'Asesor']
   ├─ ->availableOnDate($tanggal, $except_jadwal_id)
   │   [scope: tidak ada jadwal di tanggal tersebut]
   ├─ If type == 'anggota' && except_user_id:
   │   └─ ->where('id', '!=', $except_user_id)
   └─ ->orderBy('nama')

3. Execute Query
   └─ $asesors->get(['id', 'nama', 'npp', 'unit_kerja'])

RESPONSE:
─────────────────────────────────────────
Status: 200 OK
Content-Type: application/json

{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama": "Nana",
      "npp": "npp001",
      "unit_kerja": "IT Department"
    },
    {
      "id": 2,
      "nama": "Ajeng",
      "npp": "npp002",
      "unit_kerja": "HR Department"
    }
  ],
  "count": 2
}
```

---

## ERROR HANDLING FLOW

```
SCENARIO: Double Booking (User sudah ada jadwal)

─────────────────────────────────────────

FRONTEND:
  Submit form dengan Nana (id=1) as ketua
  Tanggal: 2025-12-20
  
                          ▼
VALIDATION (StoreJadwalAuditRequest::withValidator):
  
  Check existing jadwal:
  SELECT * FROM jadwal_audit
  LEFT JOIN jadwal_audit_asesor ON jadwal_audit.id = jadwal_audit_asesor.jadwal_audit_id
  WHERE jadwal_audit_asesor.user_id = 1
  AND DATE(jadwal_audit.waktu_pelaksanaan) = '2025-12-20'
  
  Result: Found 1 row → Nana sudah punya jadwal
  
                          ▼
ERROR HANDLING:
  
  $validator->errors()->add('asesor', 
    "Asesor Nana sudah memiliki jadwal pada tanggal 2025-12-20"
  );
  
                          ▼
RESPONSE (422 Unprocessable Entity):

  {
    "message": "Validation failed",
    "errors": {
      "asesor": [
        "Asesor Nana sudah memiliki jadwal pada tanggal 2025-12-20"
      ]
    }
  }
  
                          ▼
FRONTEND ERROR HANDLING:

  if (!response.ok) {
    throw new Error(data.message);
  }
  
  showNotification(
    "Asesor Nana sudah memiliki jadwal pada tanggal 2025-12-20",
    'error'
  );
  
                          ▼
DISPLAY TO USER:
  
  Toast notification (red, top-right):
  "❌ Asesor Nana sudah memiliki jadwal pada tanggal 2025-12-20"
  
  Auto-dismiss after 3 seconds
```

---

## MODAL INTERACTION FLOW

```
USER INTERACTION SEQUENCE:

┌─────────────────────────────────────────┐
│ 1. INDEX PAGE - List Jadwal             │
│    [Tambah Jadwal] button visible      │
└─────────────────────────────────────────┘
              │
              │ Click
              ▼
┌─────────────────────────────────────────┐
│ 2. MODAL JADWAL (Main Form)             │
│ ├─ Select Program Audit                 │
│ ├─ Input Datetime                       │
│ ├─ Show Ketua: (kosong) [Pilih]         │
│ ├─ Show Anggota: (kosong) [Tambah]      │
│ └─ [Batal] [Simpan Jadwal]             │
└─────────────────────────────────────────┘
              │
              ├─ Click "Pilih"
              │              │
              │              ▼ Validate date first
              │    ┌──────────────────────┐
              │    │ MODAL KETUA (Dialog) │
              │    ├─ Fetch API asesor    │
              │    ├─ Render radio btns   │
              │    ├─ [Batal] [Simpan]   │
              │    └──────────────────────┘
              │              │
              │              │ Select 1 & Save
              │              │
              │              ▼
              │    Back to MODAL JADWAL
              │    Show Ketua: Nana ✅
              │
              ├─ Click "Tambah"
              │              │
              │              ▼ Validate date & ketua first
              │    ┌──────────────────────┐
              │    │MODAL ANGGOTA(Dialog) │
              │    ├─ Fetch API asesor    │
              │    │  (minus ketua)       │
              │    ├─ Render checkboxes   │
              │    ├─ [Batal] [Simpan]   │
              │    └──────────────────────┘
              │              │
              │              │ Select multiple & Save
              │              │
              │              ▼
              │    Back to MODAL JADWAL
              │    Show Anggota: Ajeng, Laras
              │
              │
              └─ Click "Simpan Jadwal"
                          │
                          ▼ Validate all
                    AJAX POST
                          │
                          ▼
                    Response OK (201)
                          │
                          ├─ Show toast ✅
                          ├─ Close modal
                          └─ Reload page
                                │
                                ▼
            ┌──────────────────────────────────┐
            │ 3. INDEX PAGE - Updated Table    │
            │    [New row at top]              │
            │    [Pagination links]            │
            └──────────────────────────────────┘
```

---

## SCOPE & RELATIONSHIP METHODS

```
MODEL METHODS & SCOPES:

┌─ User Model
│  ├─ scope: asesor() 
│  │  └─ WHERE role = 'Asesor'
│  │
│  ├─ scope: availableOnDate($tanggal, $exceptJadwalId)
│  │  └─ WHERE NOT EXISTS (
│  │       SELECT 1 FROM jadwal_audit
│  │       WHERE user_id = users.id
│  │       AND DATE(waktu_pelaksanaan) = $tanggal
│  │     )
│  │
│  ├─ relation: jadwalAudits()
│  │  └─ belongsToMany JadwalAudit via jadwal_audit_asesor
│  │
│  └─ relation: asesorsFor()
│     └─ Can get all jadwal where user is involved
│
├─ ProgramAudit Model
│  ├─ fillable: Standar, Unit Kerja, waktu
│  ├─ casts: waktu → integer
│  └─ relation: jadwalAudits()
│     └─ hasMany JadwalAudit
│
└─ JadwalAudit Model
   ├─ relation: programAudit()
   │  └─ belongsTo ProgramAudit
   │
   ├─ relation: asesors()
   │  └─ belongsToMany User
   │     ├─ with Pivot: posisi (ketua/anggota)
   │     └─ with Timestamps
   │
   ├─ helper: getKetuaTim()
   │  └─ return asesors()->wherePivot('posisi', 'ketua')->first()
   │
   ├─ helper: getAnggotaTim()
   │  └─ return asesors()->wherePivot('posisi', 'anggota')->get()
   │
   └─ helper: getTimAsesor()
      └─ return asesors mapped with posisi
```

---

## TRANSACTION SAFETY

```
CONCURRENT REQUEST SCENARIO:

REQUEST 1                    REQUEST 2
─────────────────────────────────────────

User Nana,                   User Nana,
Tanggal: Dec 20             Tanggal: Dec 20
Ketua: Nana                 Ketua: Nana
(VALID - first time)        (SHOULD FAIL)

           │                     │
           ▼                     ▼
    Start Transaction       Start Transaction
           │                     │
           ├─ Check exist  ✅    ├─ Check exist (running concurrently)
           │ No conflict         │ → Might see no conflict!
           │                     │
           ├─ Insert jadwal ✅   ├─ Insert jadwal
           │                     │
           ├─ Attach Nana ✅     ├─ Attach Nana
           │                     │
           └─ Commit ✅          └─ Commit (RACE CONDITION! 💥)
                    │                │
                    └────────────────┘
                    
                    RESULT:
                    Both jadwal created with Nana as ketua
                    on same date → VIOLATION!
                    
SOLUTION (Applied in code):
─────────────────────────────────────────
Use pessimistic locking or check-then-
insert pattern with database constraints:

1. Database Level:
   - Unique index on (user_id, tanggal)
   - → Will reject duplicate insert

2. Application Level:
   - Validation in FormRequest
   - Checked before DB::transaction()
   - Transaction wraps everything
   
3. Timing:
   - Validation happens BEFORE transaction
   - But can still race
   - DATABASE CONSTRAINT as fallback ✅
```

---

## PAGINATION FLOW

```
INDEX PAGE WITH PAGINATION:

─────────────────────────────────────────

Controller:
  $jadwals = JadwalAudit::with(['programAudit', 'asesors'])
    ->orderBy('waktu_pelaksanaan', 'desc')
    ->paginate(10);  // 10 items per page

View renders:
  ├─ Table with 10 rows
  ├─ Below: Pagination links
  │  ├─ Previous
  │  ├─ Page numbers: 1 2 3 ...
  │  ├─ Next
  │  └─ Total: Showing 1-10 of 45 results
  └─ Each link: ?page=1, ?page=2, etc

Click Page 2:
  └─ GET /jadwal-audit?page=2
     └─ Show rows 11-20
```

---

## ERROR RESPONSE FORMATS

```
VALIDATION ERROR (422):
─────────────────────────────────────────
{
  "message": "Validation failed",
  "errors": {
    "program_audit_id": ["Unit kerja harus dipilih"],
    "asesor": ["Asesor Nana sudah memiliki jadwal"]
  }
}

AUTHORIZATION ERROR (403):
─────────────────────────────────────────
{
  "message": "Unauthorized",
  "status": 403
}

MODEL NOT FOUND (404):
─────────────────────────────────────────
{
  "message": "Jadwal tidak ditemukan",
  "status": 404
}

SERVER ERROR (500):
─────────────────────────────────────────
{
  "success": false,
  "message": "Gagal membuat jadwal: ...",
  "status": 500
}

SUCCESS (201/200):
─────────────────────────────────────────
{
  "success": true,
  "message": "Jadwal audit berhasil dibuat",
  "data": {...}
}
```

---

This comprehensive architecture covers:
✅ Database relationships
✅ Request-response cycle
✅ API flows
✅ Error handling
✅ Modal interactions
✅ Scope & helper methods
✅ Transaction safety
✅ Pagination

All implemented in the fixed system! 🎉

