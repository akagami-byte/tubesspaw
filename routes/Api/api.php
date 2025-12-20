<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AsesorController;
use App\Http\Controllers\ProgramAuditController;

Route::middleware(['auth:sanctum'])->group(function () {
    // Asesor API endpoints
    Route::get('/asesor/available', [AsesorController::class, 'getAvailableAsesor']);
    Route::get('/asesor/{id}', [AsesorController::class, 'getAsesorDetail']);

    // Program Audit API
    Route::get('/program-audit/list', [ProgramAuditController::class, 'getList']);
});
