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
        Schema::create('pemeriksaan', function (Blueprint $table) {
            $table->string('no_rm')->primary();
            $table->date('tgl_pemeriksaan');
            $table->string('no_pasien');
            $table->string('kode_dokter');
            $table->string('kode_sakit');
            $table->foreign('no_pasien')->references('no_pasien')->on('pasien');
            $table->foreign('kode_dokter')->references('kode_dokter')->on('dokter');
            $table->foreign('kode_sakit')->references('kode_sakit')->on('sakit');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
