<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AsesorController extends Controller
{
    /**
     * Get daftar asesor available untuk tanggal tertentu
     */
    public function getAvailableAsesor(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tanggal' => 'required|date_format:Y-m-d',
                'except_user_id' => 'nullable|exists:users,id',
                'except_jadwal_id' => 'nullable|exists:jadwal_audit,id',
                'type' => 'nullable|in:ketua,anggota'
            ]);

            $tanggal = $validated['tanggal'];
            $exceptUserId = $validated['except_user_id'] ?? null;
            $exceptJadwalId = $validated['except_jadwal_id'] ?? null;
            $type = $validated['type'] ?? null;

            $query = User::asesor()
                        ->availableOnDate($tanggal, $exceptJadwalId)
                        ->orderBy('nama');

            // Jika type = 'anggota', exclude ketua yang sudah dipilih
            if ($type === 'anggota' && $exceptUserId) {
                $query->where('id', '!=', $exceptUserId);
            }

            $asesors = $query->get(['id', 'nama', 'npp', 'unit_kerja']);

            return response()->json([
                'success' => true,
                'data' => $asesors,
                'count' => $asesors->count()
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
                'message' => 'Gagal mengambil daftar asesor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detail asesor
     */
    public function getAsesorDetail($id): JsonResponse
    {
        try {
            $asesor = User::asesor()->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $asesor->only(['id', 'nama', 'npp', 'unit_kerja', 'role'])
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Asesor tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail asesor: ' . $e->getMessage()
            ], 500);
        }
    }
}
