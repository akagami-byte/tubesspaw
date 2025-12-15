<?php

namespace App\Http\Controllers;

use App\Models\PertanyaanAudit;
use App\Models\ProgramAudit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PertanyaanAuditController extends Controller
{
    /**
     * Tampilkan daftar pertanyaan untuk program audit tertentu
     */
    public function index(Request $request, ProgramAudit $program)
    {
        $this->ensureAuthorizedProgram($program);

        $pertanyaan = $program->pertanyaanAudits()->latest()->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pertanyaan->map(fn ($p) => [
                    'id' => $p->id,
                    'pertanyaan' => $p->pertanyaan,
                    'target' => $p->target,
                    'status' => $p->status,
                    'catatan' => $p->catatan,
                ])
            ]);
        }

        return view('asesor.pertanyaan.index', [
            'program' => $program,
            'pertanyaan' => $pertanyaan,
            'title' => 'Manajemen Pertanyaan Audit'
        ]);
    }

    /**
     * Form create pertanyaan audit
     */
    public function create(ProgramAudit $program)
    {
        $this->ensureAuthorizedProgram($program);

        return view('asesor.pertanyaan.create', [
            'program' => $program,
            'title' => 'Tambah Pertanyaan'
        ]);
    }

    /**
     * Simpan pertanyaan audit baru
     */
    public function store(Request $request, ProgramAudit $program): JsonResponse
    {
        $this->ensureAuthorizedProgram($program);

        try {
            $validated = $request->validate([
                'pertanyaan' => 'required|string|max:1000',
                'target' => 'required|integer|min:1|max:100',
                'catatan' => 'nullable|string|max:500',
                'status' => 'nullable|in:aktif,nonaktif'
            ], [
                'pertanyaan.required' => 'Pertanyaan harus diisi',
                'target.required' => 'Target harus diisi',
                'target.integer' => 'Target harus berupa angka',
                'target.min' => 'Target minimal 1',
                'target.max' => 'Target maksimal 100'
            ]);

            $validated['program_audit_id'] = $program->id;
            $validated['status'] = $validated['status'] ?? 'aktif';

            $pertanyaan = PertanyaanAudit::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pertanyaan berhasil ditambahkan',
                'data' => $pertanyaan
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pertanyaan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan detail pertanyaan
     */
    public function show(ProgramAudit $program, PertanyaanAudit $pertanyaan)
    {
        $this->ensureAuthorizedProgram($program);

        $pertanyaan->load(['jawabanAssessments.selfAssessment', 'verifikasiAudits']);

        return response()->json([
            'success' => true,
            'data' => $pertanyaan
        ]);
    }

    /**
     * Form edit pertanyaan
     */
    public function edit(ProgramAudit $program, PertanyaanAudit $pertanyaan)
    {
        $this->ensureAuthorizedProgram($program);

        return view('asesor.pertanyaan.edit', [
            'program' => $program,
            'pertanyaan' => $pertanyaan,
            'title' => 'Edit Pertanyaan'
        ]);
    }

    /**
     * Update pertanyaan audit
     */
    public function update(Request $request, ProgramAudit $program, PertanyaanAudit $pertanyaan): JsonResponse
    {
        $this->ensureAuthorizedProgram($program);

        try {
            $validated = $request->validate([
                'pertanyaan' => 'required|string|max:1000',
                'target' => 'required|integer|min:1|max:100',
                'catatan' => 'nullable|string|max:500',
                'status' => 'nullable|in:aktif,nonaktif'
            ]);

            $pertanyaan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pertanyaan berhasil diperbarui',
                'data' => $pertanyaan
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui pertanyaan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus pertanyaan audit
     */
    public function destroy(ProgramAudit $program, PertanyaanAudit $pertanyaan): JsonResponse
    {
        $this->ensureAuthorizedProgram($program);

        try {
            // Cek apakah ada jawaban yang sudah diisi
            if ($pertanyaan->jawabanAssessments()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak bisa menghapus pertanyaan yang sudah memiliki jawaban'
                ], 422);
            }

            $pertanyaan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pertanyaan berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pertanyaan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    protected function ensureAuthorizedProgram(ProgramAudit $program): void
    {
        $user = auth()->user();
        $allowed = $user && ($user->role === 'Admin' || $program->created_by === $user->id);
        if (! $allowed) {
            abort(403, 'Akses ditolak');
        }
    }
}
