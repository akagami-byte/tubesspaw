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
        Schema::create('verifikasi_audit', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('unit_kerja');
            $table->string('area')->nullable();
            $table->integer('target');
            $table->integer('realisasi');
            $table->integer('persentase'); //terhitung otomatis
            $table->string('status')->default('belum'); // belum | lulus | tidak
            $table->timestamps();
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
