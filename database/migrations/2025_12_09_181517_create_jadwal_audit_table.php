<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('jadwal_audit', function (Blueprint $table) {
    //         $table->id();
    //         $table->foreignId('id_program')->constrained('program_audit_asesor');
    //         $table->date('tanggal_audit');
    //         $table->string('unit_kerja');
    //         $table->string('ketua_tim');
    //         $table->string('anggota_tim');
    //         $table->timestamps();
    //     });         
    // }

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     Schema::dropIfExists('jadwal_audit');  
    // }
        public function up(): void
    {
        Schema::create('jadwal_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_audit_id')->constrained('program_audit')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('unit_kerja');
            $table->dateTime('waktu_pelaksanaan');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'completed', 'cancelled'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_audit');
    }

};
