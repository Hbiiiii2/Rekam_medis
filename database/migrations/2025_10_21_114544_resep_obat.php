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
        Schema::create('resep_obat', function (Blueprint $table) {
            $table->id()->autoIncrement()->primary();
            $table->string('no_rm');
            $table->string('kode_obat');
            $table->string('dosis');
            $table->foreign('no_rm')->references('no_rm')->on('pemeriksaan');
            $table->foreign('kode_obat')->references('kode_obat')->on('obat');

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
