<?php

namespace App\Http\Controllers;

use App\Models\ProgramAudit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProgramAuditController extends Controller
{
    /**
     * Tampilkan daftar program audit
     */
    public function index()
    {
        $programs = ProgramAudit::where('created_by', auth()->id())
            ->with(['jadwalAudits.selfAssessments'])
            ->get();

        foreach ($programs as $program) {
            if ($program->status === 'aktif') {
                $allAssessments = $program->jadwalAudits->flatMap->selfAssessments;
                
                if ($allAssessments->count() > 0) {
                    $allVerified = $allAssessments->every(fn($a) => $a->status === 'verified');
                    
                    if ($allVerified) {
                        $program->update(['status' => 'selesai']);
                        $program->status = 'selesai';
                    }
                }
            }
        }

        return view('asesor.programaudit.programaudit', compact('programs'));
    }

    /**
     * Form create program audit
     */
    public function create()
    {
        $programs = ProgramAudit::where('created_by', auth()->id())->get();
        return view('asesor.programaudit.popup-programaudit', compact('programs'));
    }

    /**
     * Simpan program audit baru
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nama_program' => 'required|string',
                'unit_kerja' => 'required|string',
                'tahun' => 'required|integer|min:2020|max:2099',
                'deskripsi' => 'nullable|string',
                // 'status' => 'required|in:draft,aktif,selesai' // Removed status from validation
            ]);

            $validated['created_by'] = auth()->id();
            $validated['status'] = 'draft'; // Force draft

            $program = ProgramAudit::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Program audit berhasil dibuat',
                'data' => $program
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
                'message' => 'Gagal membuat program audit: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan detail program audit
     */
    public function show(ProgramAudit $program)
    {
        $program->load('jadwalAudits', 'pertanyaanAudits');
        $programs = ProgramAudit::where('created_by', auth()->id())->get();
        return view('asesor.programaudit.programaudit', compact('programs', 'program'));
    }

    /**
     * Form edit program audit
     */
    public function edit(ProgramAudit $program)
    {
        $program->load('pertanyaanAudits');
        return view('asesor.programaudit.tambahpertanyaan.tambahpertanyaan', [
            'program' => $program,
            'title' => 'Kelola Pertanyaan Program'
        ]);
    }

    /**
     * Update program audit
     */
    public function update(Request $request, ProgramAudit $program): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nama_program' => 'required|string',
                'unit_kerja' => 'required|string',
                'tahun' => 'required|integer|min:2020|max:2099',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:draft,aktif,selesai'
            ]);

            $program->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Program audit berhasil diperbarui',
                'data' => $program
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui program audit: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Aktifkan Program Audit
     */
    public function activate(ProgramAudit $program): JsonResponse
    {
        try {
            // Validasi ownership
            if ($program->created_by !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Validasi minimal 1 pertanyaan aktif
            $activeQuestionsCount = $program->pertanyaanAudits()->where('status', 'aktif')->count();
            
            if ($activeQuestionsCount == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengaktifkan: Program harus memiliki minimal 1 pertanyaan audit aktif.'
                ], 422);
            }

            // Update status
            $program->update(['status' => 'aktif']);

            return response()->json([
                'success' => true,
                'message' => 'Program audit berhasil diaktifkan',
                'data' => $program
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengaktifkan program: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus program audit
     */
    public function destroy(ProgramAudit $program): JsonResponse
    {
        try {
            // Cek jika sudah ada jadwal audit yang menggunakan program ini
            if ($program->jadwalAudits()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak bisa menghapus program audit yang sudah memiliki jadwal'
                ], 422);
            }

            $program->delete();

            return response()->json([
                'success' => true,
                'message' => 'Program audit berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus program audit: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API - Get daftar program audit untuk dropdown
     */
    public function getList(): JsonResponse
    {
        $programs = ProgramAudit::select('id', 'nama_program', 'unit_kerja', 'tahun')
                        ->orderBy('unit_kerja')
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $programs
        ]);
    }
}
