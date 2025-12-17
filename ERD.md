# Entity Relationship Diagram (ERD)

Documented structure of the `sistem_audit` database based on migration files.

## 📋 Table Descriptions

### 1. **users**
*   **id** (PK)
*   `nama` (string)
*   `username` (string)
*   `password` (string)
*   `npp` (string, unique)
*   `unit_kerja` (string)
*   `role` (enum: 'Asesor', 'Asesi', 'Admin')

### 2. **program_audit**
*   **id** (PK)
*   `created_by` (FK -> users.id)
*   `nama_program` (string)
*   `unit_kerja` (string)
*   `tahun` (year)
*   `deskripsi` (text, nullable)
*   `status` (enum: 'draft', 'aktif', 'selesai', default: 'draft')

### 3. **jadwal_audit**
*   **id** (PK)
*   `program_audit_id` (FK -> program_audit.id)
*   `created_by` (FK -> users.id)
*   `unit_kerja` (string)
*   `waktu_pelaksanaan` (datetime)
*   `deskripsi` (text, nullable)
*   `status` (enum: 'draft', 'scheduled', 'completed', 'cancelled', default: 'draft')

### 4. **jadwal_audit_asesor** (Pivot Table)
Links **jadwal_audit** and **users** (Asesors).
*   **id** (PK)
*   `jadwal_audit_id` (FK -> jadwal_audit.id)
*   `user_id` (FK -> users.id)
*   `posisi` (enum: 'ketua', 'anggota', default: 'anggota')
*   *Unique Constraint*: [jadwal_audit_id, user_id]

### 5. **pertanyaan_audit**
*   **id** (PK)
*   `program_audit_id` (FK -> program_audit.id)
*   `pertanyaan` (text)
*   `target` (text)
*   `catatan` (text, nullable)
*   `status` (enum: 'aktif', 'nonaktif', default: 'aktif')

### 6. **self_assessment**
*   **id** (PK)
*   `jadwal_audit_id` (FK -> jadwal_audit.id)
*   `asesi_id` (FK -> users.id)
*   `status` (enum: 'draft', 'submitted', 'verified', default: 'draft')
*   `catatan` (text, nullable)
*   `submitted_at` (timestamp, nullable)
*   *Unique Constraint*: [jadwal_audit_id, asesi_id]

### 7. **jawaban_assessment**
*   **id** (PK)
*   `self_assessment_id` (FK -> self_assessment.id)
*   `pertanyaan_audit_id` (FK -> pertanyaan_audit.id)
*   `realisasi` (text)
*   `file_path` (string, nullable)
*   *Unique Constraint*: [self_assessment_id, pertanyaan_audit_id]

### 8. **verifikasi_audit**
*   **id** (PK)
*   `program_audit_id` (FK -> program_audit.id)
*   `jawaban_assessment_id` (FK -> jawaban_assessment.id, Unique)
*   `verified_by` (FK -> users.id, nullable)
*   `target` (text) - *Snapshot of Pertanyaan target*
*   `realisasi` (text) - *Snapshot of Jawaban realisasi*
*   `status` (enum: 'belum_verifikasi', 'lulus', 'tidak_lulus', default: 'belum_verifikasi')
*   `catatan` (text, nullable)
*   `verified_at` (timestamp, nullable)

---

## 🔗 Relationships Summary

*   **users (1) ──── (N) program_audit**: User creates multiple programs.
*   **program_audit (1) ──── (N) jadwal_audit**: A program has multiple schedules.
*   **users (1) ──── (N) jadwal_audit**: User creates multiple schedules.
*   **jadwal_audit (N) ──── (M) users**: Via `jadwal_audit_asesor` pivot (Many Asesors per Schedule).
*   **program_audit (1) ──── (N) pertanyaan_audit**: A program has multiple questions.
*   **jadwal_audit (1) ──── (N) self_assessment**: A schedule generates assessments for multiple Asesis.
*   **users (1) ──── (N) self_assessment**: An Asesi fills multiple assessments.
*   **self_assessment (1) ──── (N) jawaban_assessment**: One assessment has multiple answers.
*   **pertanyaan_audit (1) ──── (N) jawaban_assessment**: One question is answered in multiple assessments.
*   **jawaban_assessment (1) ──── (1) verifikasi_audit**: One answer has exactly one verification (after verified).
*   **program_audit (1) ──── (N) verifikasi_audit**: Direct link for filtering/grouping verifications by program.
*   **users (1) ──── (N) verifikasi_audit**: User (Asesor) verifies multiple answers.

---

## 📊 ER Diagram (Mermaid)

```mermaid
erDiagram
    users {
        bigint id PK
        string nama
        string username
        string npp
        string unit_kerja
        enum role "Asesor, Asesi, Admin"
    }

    program_audit {
        bigint id PK
        bigint created_by FK
        string nama_program
        string unit_kerja
        year tahun
        enum status "draft, aktif, selesai"
    }

    jadwal_audit {
        bigint id PK
        bigint program_audit_id FK
        bigint created_by FK
        string unit_kerja
        datetime waktu_pelaksanaan
        enum status "draft, scheduled, completed, cancelled"
    }

    jadwal_audit_asesor {
        bigint id PK
        bigint jadwal_audit_id FK
        bigint user_id FK
        enum posisi "ketua, anggota"
    }

    pertanyaan_audit {
        bigint id PK
        bigint program_audit_id FK
        text pertanyaan
        text target
        enum status "aktif, nonaktif"
    }

    self_assessment {
        bigint id PK
        bigint jadwal_audit_id FK
        bigint asesi_id FK
        enum status "draft, submitted, verified"
        timestamp submitted_at
    }

    jawaban_assessment {
        bigint id PK
        bigint self_assessment_id FK
        bigint pertanyaan_audit_id FK
        text realisasi
        string file_path
    }

    verifikasi_audit {
        bigint id PK
        bigint program_audit_id FK
        bigint jawaban_assessment_id FK
        bigint verified_by FK
        text target "Snapshot"
        text realisasi "Snapshot"
        enum status "belum_verifikasi, lulus, tidak_lulus"
        timestamp verified_at
    }

    %% Relationships
    users ||--o{ program_audit : "creates"
    users ||--o{ jadwal_audit : "creates"
    users ||--o{ self_assessment : "fills (Asesi)"
    users ||--o{ verifikasi_audit : "verifies (Asesor)"
    users ||--o{ jadwal_audit_asesor : "assigned to"
    
    program_audit ||--o{ jadwal_audit : "has"
    program_audit ||--o{ pertanyaan_audit : "contains"
    program_audit ||--o{ verifikasi_audit : "aggregates"

    jadwal_audit ||--o{ jadwal_audit_asesor : "has team"
    jadwal_audit ||--o{ self_assessment : "generates"

    self_assessment ||--o{ jawaban_assessment : "contains"
    
    pertanyaan_audit ||--o{ jawaban_assessment : "answered in"

    jawaban_assessment ||--|| verifikasi_audit : "verified by"
```
