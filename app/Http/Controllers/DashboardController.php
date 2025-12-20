<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramAudit;
use App\Models\VerifikasiAudit;
use App\Models\PertanyaanAudit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Total Audit (Program Audit)
        $totalAudit = ProgramAudit::where('created_by', $userId)->count();

        // 2, 3 & 4. Status Audit & Donut Chart
        // Hitung jumlah VerifikasiAudit (bukan Program) yang statusnya Lulus / Tidak Lulus
        $distribusiHasil = VerifikasiAudit::whereHas('programAudit', function ($q) use ($userId) {
                $q->where('created_by', $userId);
            })
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $lulusCount = $distribusiHasil['lulus'] ?? 0;
        $tidakLulusCount = $distribusiHasil['tidak_lulus'] ?? 0;

        // Hitung Belum Verifikasi (Jumlah Pertanyaan / Jawaban dalam SelfAssessment status 'submitted')
        $belumVerifikasiCount = \App\Models\JawabanAssessment::whereHas('selfAssessment', function ($q) use ($userId) {
            $q->where('status', 'submitted')
              ->whereHas('jadwalAudit.programAudit', function ($q2) use ($userId) {
                  $q2->where('created_by', $userId);
              });
        })->count();

        // Normalisasi data chart untuk memastikan label selalu ada meski 0
        $chartData = [
            'labels' => ['Lulus', 'Tidak Lulus', 'Belum Verifikasi'],
            'data' => [
                $lulusCount,
                $tidakLulusCount,
                $belumVerifikasiCount
            ]
        ];

        // 5. Table: Hasil Verifikasi Terkini (Limit 5)
        $recentVerifications = VerifikasiAudit::with('programAudit')
            ->whereHas('programAudit', function ($q) use ($userId) {
                $q->where('created_by', $userId);
            })
            ->latest('verified_at')
            ->take(5)
            ->get();

        // 6. Line Chart: Tren Audit (Pertanyaan yang dibuat 5 hari terakhir)
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(4); // 5 hari termasuk hari ini

        $trenAuditRaw = PertanyaanAudit::whereHas('programAudit', function ($q) use ($userId) {
                $q->where('created_by', $userId);
            })
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');

        // Fill zero dates
        $trenLabels = [];
        $trenData = [];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $displayDate = $date->format('d M');
            
            $trenLabels[] = $displayDate;
            $trenData[] = $trenAuditRaw[$dateStr] ?? 0;
        }

        $trenChart = [
            'labels' => $trenLabels,
            'data' => $trenData
        ];

        return view('asesor.dashboard', compact(
            'totalAudit',
            'lulusCount',
            'tidakLulusCount',
            'chartData',
            'recentVerifications',
            'trenChart'
        ));
    }
}
