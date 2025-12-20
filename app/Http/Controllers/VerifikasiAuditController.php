<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VerifikasiAudit;
use App\Models\JawabanAssessment;
use App\Models\SelfAssessment;
use App\Models\ProgramAudit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class VerifikasiAuditController extends Controller
{
    /**
     * Tampilkan detail hasil verifikasi untuk self assessment
     */
    public function showAssessment(SelfAssessment $selfAssessment)
    {
        $program = $selfAssessment->jadwalAudit->programAudit;
        
        // Validasi akses (Asesor harus pembuat program)
        if ($program->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Load relasi
        $selfAssessment->load([
            'asesi',
            'jawabanAssessments.pertanyaanAudit',
            'jawabanAssessments.verifikasiAudit' // Load hasil verifikasi per jawaban
        ]);

        return view('asesor.verifikasi.detail', [
            'selfAssessment' => $selfAssessment,
            'program' => $program,
            'title' => 'Detail Verifikasi'
        ]);
    }

    /**
     * Tampilkan daftar verifikasi untuk asesor
     */
    public function index(Request $request)
    {
        // Hanya untuk Asesor
        if (Auth::user()->role !== 'Asesor') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $filters = $request->only(['program_audit_id', 'status']);

        // Get self assessment yang submitted atau verified (untuk history)
        $assessments = SelfAssessment::query()
            ->with(['asesi', 'jadwalAudit.programAudit', 'verifikasiAudits']) // Eager load relations
            ->whereHas('jadwalAudit.programAudit', function ($q) {
                $q->where('created_by', Auth::id()); // Hanya program yang dibuat asesor terkait
            })
            ->when($filters['program_audit_id'] ?? null, fn ($q, $value) => 
                $q->whereHas('jadwalAudit', fn($sq) => $sq->where('program_audit_id', $value))
            )
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', $value))
            ->whereIn('status', ['submitted', 'verified']) // Hanya tampilkan yang sudah submit
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Get options untuk filter
        $programs = ProgramAudit::where('created_by', Auth::id())
            ->select('id', 'unit_kerja')
            ->get();

        return view('asesor.verifikasi.index', [
            'title' => 'Verifikasi Self Assessment',
            'assessments' => $assessments,
            'programs' => $programs,
            'filters' => $filters,
        ]);
    }

    /**
     * Tampilkan form verifikasi untuk jawaban tertentu
     */
    public function create(SelfAssessment $selfAssessment)
    {
        // Verifikasi bahwa asesor adalah pembuat program
        $program = $selfAssessment->jadwalAudit->programAudit;
        if ($program->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk verifikasi ini.');
        }

        // Cek bahwa self assessment sudah submitted
        if (!$selfAssessment->isSubmitted()) {
            return back()->with('error', 'Self Assessment belum disubmit oleh asesi.');
        }

        // Load data
        $selfAssessment->load([
            'jawabanAssessments.pertanyaanAudit',
            'asesi'
        ]);

        // Get atau create verifikasi untuk setiap jawaban
        $verifikasiList = [];
        foreach ($selfAssessment->jawabanAssessments as $jawaban) {
            $verifikasi = $jawaban->verifikasiAudit ?? VerifikasiAudit::make([
                'program_audit_id' => $program->id,
                'target' => $jawaban->pertanyaanAudit->target,
                'realisasi' => $jawaban->realisasi,
                'status' => 'belum_verifikasi'
            ]);
            $verifikasiList[] = $verifikasi;
        }

        return view('asesor.verifikasi.create', [
            'selfAssessment' => $selfAssessment,
            'program' => $program,
            'verifikasiList' => $verifikasiList,
            'title' => 'Verifikasi Jawaban'
        ]);
    }

    /**
     * Simpan verifikasi
     */
    public function store(Request $request, SelfAssessment $selfAssessment)
    {
        $program = $selfAssessment->jadwalAudit->programAudit;
        if ($program->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        if (!$selfAssessment->isSubmitted()) {
            return response()->json([
                'success' => false,
                'message' => 'Self Assessment belum disubmit.'
            ], 422);
        }

        try {
            $validated = $request->validate([
                'verifikasi' => 'required|array',
                'verifikasi.*.jawaban_assessment_id' => 'required|exists:jawaban_assessment,id',
                'verifikasi.*.status' => 'required|in:lulus,tidak_lulus',
                'verifikasi.*.catatan' => 'nullable|string|max:500'
            ]);

            // Simpan verifikasi untuk setiap jawaban
            foreach ($validated['verifikasi'] as $item) {
                $jawaban = JawabanAssessment::find($item['jawaban_assessment_id']);
                
                VerifikasiAudit::updateOrCreate(
                    [
                        'jawaban_assessment_id' => $jawaban->id
                    ],
                    [
                        'program_audit_id' => $program->id,
                        'target' => $jawaban->pertanyaanAudit->target,
                        'realisasi' => $jawaban->realisasi,
                        'status' => $item['status'],
                        'catatan' => $item['catatan'] ?? null,
                        'verified_by' => Auth::id(),
                        'verified_at' => now()
                    ]
                );
            }

            // Update status self assessment menjadi verified
            $selfAssessment->update(['status' => 'verified']);

            return redirect()->route('verifikasi.index')
                ->with('success', 'Verifikasi berhasil disimpan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan verifikasi: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Tampilkan detail verifikasi
     */
    public function show(VerifikasiAudit $verifikasi)
    {
        $program = $verifikasi->programAudit;
        if ($program->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $verifikasi->load([
            'jawabanAssessment.selfAssessment.asesi',
            'jawabanAssessment.pertanyaanAudit',
            'verifiedBy'
        ]);

        return view('asesor.verifikasi.show', [
            'verifikasi' => $verifikasi,
            'title' => 'Detail Verifikasi'
        ]);
    }

    /**
     * Update verifikasi
     */
    public function update(Request $request, VerifikasiAudit $verifikasi): JsonResponse
    {
        $program = $verifikasi->programAudit;
        if ($program->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        try {
            $validated = $request->validate([
                'status' => 'required|in:lulus,tidak_lulus',
                'catatan' => 'nullable|string|max:500'
            ]);

            $validated['verified_by'] = Auth::id();
            $validated['verified_at'] = now();

            $verifikasi->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Verifikasi berhasil diperbarui'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus verifikasi
     */
    public function destroy(VerifikasiAudit $verifikasi): JsonResponse
    {
        $program = $verifikasi->programAudit;
        if ($program->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses.'
            ], 403);
        }

        try {
            $verifikasi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Verifikasi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }
}


