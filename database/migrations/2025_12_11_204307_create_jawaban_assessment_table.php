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
        Schema::create('jawaban_assessment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('self_assessment_id')->constrained('self_assessment')->onDelete('cascade');
            $table->foreignId('pertanyaan_audit_id')->constrained('pertanyaan_audit')->onDelete('cascade');
            $table->integer('realisasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
            
            $table->unique(['self_assessment_id', 'pertanyaan_audit_id']);
            $table->index('pertanyaan_audit_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_assessment');
    }
};
