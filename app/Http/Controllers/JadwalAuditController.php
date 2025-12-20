<?php

namespace App\Http\Controllers;

use App\Models\JadwalAudit;
use App\Models\ProgramAudit;
use App\Http\Requests\StoreJadwalAuditRequest;
use App\Services\JadwalAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JadwalAuditController extends Controller
{
    protected JadwalAuditService $jadwalService;

    public function __construct(JadwalAuditService $jadwalService)
    {
        $this->jadwalService = $jadwalService;
    }

    // Halaman utama daftar jadwal
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jadwals = JadwalAudit::with(['programAudit', 'asesors'])
                    ->when($search, function ($query, $search) {
                        return $query->whereHas('programAudit', function ($q) use ($search) {
                            $q->where('nama_program', 'like', "%{$search}%")
                              ->orWhere('unit_kerja', 'like', "%{$search}%")
                              ->orWhere('tahun', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('waktu_pelaksanaan', 'desc')
                    ->paginate(10);
        
        $programAudits = ProgramAudit::where('created_by', auth()->id())
                            ->where('status', 'aktif')
                            ->get();
        
        return view('asesor.jadwal.index', compact('jadwals', 'programAudits'));
    }

    // Form create jadwal (modal content)
    public function create()
    {
        $programAudits = ProgramAudit::where('created_by', auth()->id())
                            ->where('status', 'aktif')
                            ->get();
        return response()->json([
            'success' => true,
            'data' => $programAudits
        ]);
    }

    // Get list asesor available
    public function getAsesors()
    {
        $asesors = \App\Models\User::asesor()->get(['id', 'nama', 'unit_kerja']);
        
        return response()->json([
            'success' => true,
            'data' => $asesors
        ]);
    }

    // Simpan jadwal baru
    public function store(StoreJadwalAuditRequest $request): JsonResponse
    {
        try {
            $jadwal = $this->jadwalService->createJadwal($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Jadwal audit berhasil dibuat',
                'data' => $jadwal->load(['programAudit', 'asesors'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    // Detail jadwal - menggunakan Route Model Binding
    public function show(JadwalAudit $jadwal)
    {
        $jadwal->load(['programAudit', 'asesors']);
        return view('asesor.jadwal.show', compact('jadwal'));
    }

    // Hapus jadwal
    public function destroy(JadwalAudit $jadwal): JsonResponse
    {
        $jadwal->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Jadwal audit berhasil dihapus'
        ]);
    }

    public function indexAsesi()
    {
        $user = auth()->user();
        
        $jadwal = JadwalAudit::with(['programAudit', 'asesors'])
            ->whereHas('programAudit', function($q) use ($user) {
                if ($user->unit_kerja) {
                    $q->where('unit_kerja', $user->unit_kerja);
                }
            })
            ->latest()
            ->get();

        return view('asesi.jadwalasesi', compact('jadwal'));
    }
}
