<?php

namespace App\Http\Controllers;

use App\Models\SelfAssessment;
use App\Models\JadwalAudit;
use App\Models\JawabanAssessment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SelfAssessmentController extends Controller
{
    /**
     * Tampilkan daftar self assessment untuk asesi
     */
    public function index()
    {
        // Hanya untuk Asesi
        if (Auth::user()->role !== 'Asesi') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $asesiId = Auth::id();
        $selfAssessments = SelfAssessment::where('asesi_id', $asesiId)
            ->with(['jadwalAudit.programAudit', 'jawabanAssessments.pertanyaanAudit'])
            ->latest()
            ->get();

        return view('asesi.self-assessment.index', [
            'selfAssessments' => $selfAssessments,
            'title' => 'Self Assessment'
        ]);
    }

    /**
     * Tampilkan form pengisian jawaban
     */
    public function show(SelfAssessment $selfAssessment)
    {
        // Cek kepemilikan
        if ($selfAssessment->asesi_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Load data yang diperlukan
        $selfAssessment->load([
            'jadwalAudit.programAudit',
            'jawabanAssessments.pertanyaanAudit'
        ]);

        // Get pertanyaan dari program
        $program = $selfAssessment->jadwalAudit->programAudit;
        $pertanyaan = $program->pertanyaanAudits()
            ->where('status', 'aktif')
            ->get();

        // Sudah ada jawaban?
        $jawaban = $selfAssessment->jawabanAssessments()
            ->get()
            ->keyBy('pertanyaan_audit_id');

        return view('asesi.self-assessment.show', [
            'selfAssessment' => $selfAssessment,
            'pertanyaan' => $pertanyaan,
            'jawaban' => $jawaban,
            'isSubmitted' => $selfAssessment->isSubmitted(),
            'title' => 'Isi Self Assessment'
        ]);
    }

    /**
     * Simpan jawaban assessment
     */
    public function store(Request $request, SelfAssessment $selfAssessment): JsonResponse
    {
        if ($selfAssessment->asesi_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        // Jika sudah submitted, tidak bisa edit
        if ($selfAssessment->isSubmitted()) {
            return response()->json([
                'success' => false,
                'message' => 'Self Assessment sudah disubmit, tidak dapat diubah.'
            ], 422);
        }

        try {
            $validated = $request->validate([
                'jawaban' => 'required|array',
                'jawaban.*.pertanyaan_id' => 'required|exists:pertanyaan_audit,id',
                'jawaban.*.realisasi' => 'required|integer|min:0|max:100',
                'jawaban.*.catatan' => 'nullable|string|max:500'
            ]);

            // Simpan/update jawaban
            foreach ($validated['jawaban'] as $item) {
                JawabanAssessment::updateOrCreate(
                    [
                        'self_assessment_id' => $selfAssessment->id,
                        'pertanyaan_audit_id' => $item['pertanyaan_id']
                    ],
                    [
                        'realisasi' => $item['realisasi'],
                        'catatan' => $item['catatan'] ?? null
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Jawaban berhasil disimpan'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan jawaban: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit self assessment
     */
    public function update(Request $request, SelfAssessment $selfAssessment): JsonResponse
    {
        if ($selfAssessment->asesi_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        try {
            // Validasi bahwa semua pertanyaan sudah dijawab
            $program = $selfAssessment->jadwalAudit->programAudit;
            $jumlahPertanyaan = $program->pertanyaanAudits()->where('status', 'aktif')->count();
            $jumlahJawaban = $selfAssessment->jawabanAssessments()->count();

            if ($jumlahJawaban < $jumlahPertanyaan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Semua pertanyaan harus dijawab sebelum submit.'
                ], 422);
            }

            // Submit
            $selfAssessment->update([
                'status' => 'submitted',
                'submitted_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Self Assessment berhasil disubmit. Menunggu verifikasi asesor.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal submit assessment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus (reset) self assessment
     */
    public function destroy(SelfAssessment $selfAssessment): JsonResponse
    {
        if ($selfAssessment->asesi_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        try {
            if ($selfAssessment->isSubmitted()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak bisa menghapus assessment yang sudah disubmit.'
                ], 422);
            }

            $selfAssessment->jawabanAssessments()->delete();
            $selfAssessment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Self Assessment berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus assessment: ' . $e->getMessage()
            ], 500);
        }
    }
}
