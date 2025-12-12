<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop tabel lama dan recreate dengan struktur baru
        Schema::dropIfExists('verifikasi_audit');
        
        Schema::create('verifikasi_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_audit_id')->constrained('program_audit')->onDelete('cascade');
            $table->foreignId('jawaban_assessment_id')->constrained('jawaban_assessment')->onDelete('cascade');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('target');
            $table->integer('realisasi');
            $table->integer('persentase')->storedAs('ROUND((realisasi / target) * 100)');
            $table->enum('status', ['belum_verifikasi', 'lulus', 'tidak_lulus'])->default('belum_verifikasi');
            $table->text('catatan')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            $table->unique('jawaban_assessment_id');
            $table->index('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi_audit');
    }
};
