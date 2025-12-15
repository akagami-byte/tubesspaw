<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalAuditController;
use App\Http\Controllers\ProgramAuditController;
use App\Http\Controllers\PertanyaanAuditController;
use App\Http\Controllers\VerifikasiAuditController;
use App\Http\Controllers\SelfAssessmentController;
use App\Http\Controllers\Api\AsesorController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard (protected route - role-based)
// Dashboard (protected route - role-based)
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->role === 'Asesor') {
        return view('asesor.dashboard');
    } elseif ($user->role === 'Asesi') {
        $selfAssessments = App\Models\SelfAssessment::where('asesi_id', $user->id)
            ->with(['jadwalAudit.programAudit', 'jawabanAssessments'])
            ->latest()
            ->get();
            
        $totalSelesai = $selfAssessments->where('status', 'verified')->count();
        $belumDiisi = $selfAssessments->where('status', 'draft')->count();
        $belumDinilai = $selfAssessments->where('status', 'submitted')->count();
            
        return view('asesi.dashboard', [
            'selfAssessments' => $selfAssessments,
            'totalSelesai' => $totalSelesai,
            'belumDiisi' => $belumDiisi,
            'belumDinilai' => $belumDinilai
        ]);
    }
    return view('admin.dashboard');
})->middleware('auth')->name('dashboard');

// Protected routes - require auth
Route::middleware(['auth'])->group(function () {
    
    // ========== API ROUTES ==========
    Route::prefix('/api')->group(function () {
        Route::get('/asesor/available', [AsesorController::class, 'getAvailableAsesor']);
        Route::get('/asesor/{id}', [AsesorController::class, 'getAsesorDetail']);
    });
    
    // ========== ASESOR ROUTES ==========
    Route::middleware('role:Asesor')->group(function () {
        
        // Program Audit Routes (ASESOR)
        Route::prefix('/program-audit')->name('program-audit.')->group(function () {
            Route::get('/', [ProgramAuditController::class, 'index'])->name('index');
            Route::get('/create', [ProgramAuditController::class, 'create'])->name('create');
            Route::post('/', [ProgramAuditController::class, 'store'])->name('store');
            Route::get('/{program}', [ProgramAuditController::class, 'show'])->name('show');
            Route::get('/{program}/edit', [ProgramAuditController::class, 'edit'])->name('edit');
            Route::put('/{program}', [ProgramAuditController::class, 'update'])->name('update');
            Route::delete('/{program}', [ProgramAuditController::class, 'destroy'])->name('destroy');
        });

        // Pertanyaan Audit Routes (ASESOR - nested under program)
        Route::prefix('/program-audit/{program}/pertanyaan')->name('pertanyaan-audit.')->group(function () {
            Route::get('/', [PertanyaanAuditController::class, 'index'])->name('index');
            Route::get('/create', [PertanyaanAuditController::class, 'create'])->name('create');
            Route::post('/', [PertanyaanAuditController::class, 'store'])->name('store');
            Route::get('/{pertanyaan}', [PertanyaanAuditController::class, 'show'])->name('show');
            Route::get('/{pertanyaan}/edit', [PertanyaanAuditController::class, 'edit'])->name('edit');
            Route::put('/{pertanyaan}', [PertanyaanAuditController::class, 'update'])->name('update');
            Route::delete('/{pertanyaan}', [PertanyaanAuditController::class, 'destroy'])->name('destroy');
        });

        // Jadwal Audit Routes (ASESOR)
        Route::prefix('/jadwal-audit')->name('jadwal-audit.')->group(function () {
            Route::get('/', [JadwalAuditController::class, 'index'])->name('index');
            Route::get('/create', [JadwalAuditController::class, 'create'])->name('create');
            Route::post('/', [JadwalAuditController::class, 'store'])->name('store');
            Route::get('/{jadwal}', [JadwalAuditController::class, 'show'])->name('show');
            Route::delete('/{jadwal}', [JadwalAuditController::class, 'destroy'])->name('destroy');
        });

        // Verifikasi Self Assessment (ASESOR)
        Route::prefix('/verifikasi')->name('verifikasi.')->group(function () {
            Route::get('/', [VerifikasiAuditController::class, 'index'])->name('index');
            Route::get('/create/{selfAssessment}', [VerifikasiAuditController::class, 'create'])->name('create');
            Route::post('/{selfAssessment}', [VerifikasiAuditController::class, 'store'])->name('store');
            Route::get('/{verifikasi}', [VerifikasiAuditController::class, 'show'])->name('show');
            Route::put('/{verifikasi}', [VerifikasiAuditController::class, 'update'])->name('update');
            Route::delete('/{verifikasi}', [VerifikasiAuditController::class, 'destroy'])->name('destroy');
        });
    });

    // ========== ASESI ROUTES ==========
    Route::middleware('role:Asesi')->group(function () {
        
        // Jadwal Audit Route (ASESI)
        Route::get('/jadwal-program', [JadwalAuditController::class, 'indexAsesi'])->name('jadwal-audit.asesi');

        // Self Assessment Routes (ASESI)
        Route::prefix('/self-assessment')->name('self-assessment.')->group(function () {
            Route::get('/', [SelfAssessmentController::class, 'index'])->name('index');
            Route::get('/{selfAssessment}', [SelfAssessmentController::class, 'show'])->name('show');
            Route::post('/{selfAssessment}', [SelfAssessmentController::class, 'store'])->name('store');
            Route::put('/{selfAssessment}', [SelfAssessmentController::class, 'update'])->name('update');
            Route::delete('/{selfAssessment}', [SelfAssessmentController::class, 'destroy'])->name('destroy');
        });
    });
});

