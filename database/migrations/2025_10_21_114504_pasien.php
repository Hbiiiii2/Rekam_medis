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
        Schema::create('pasien', function (Blueprint $table) {
            $table->string('no_pasien')->primary();
            $table->string('nama_pasien');
            $table->string('telepon');
            $table->string('jalan');
            $table->string('kode_pos');
            $table->timestamps();
            $table->string('wilayah');

            
            $table->foreign('kode_pos')->references('kode_pos')->on('daerah');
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
