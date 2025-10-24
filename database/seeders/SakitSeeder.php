<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sakit;

class SakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sakitData = [
            ['kode_sakit' => 'S01', 'deskripsi_sakit' => 'Demam', 'nama_sakit' => 'Demam'],
            ['kode_sakit' => 'S02', 'deskripsi_sakit' => 'Batuk', 'nama_sakit' => 'Batuk'],
            ['kode_sakit' => 'S03', 'deskripsi_sakit' => 'Flu', 'nama_sakit' => 'Flu'],
            ['kode_sakit' => 'S04', 'deskripsi_sakit' => 'Sakit Kepala', 'nama_sakit' => 'Sakit Kepala'],
            ['kode_sakit' => 'S05', 'deskripsi_sakit' => 'Sakit Perut', 'nama_sakit' => 'Sakit Perut'],
            ['kode_sakit' => 'S06', 'deskripsi_sakit' => 'Diare', 'nama_sakit' => 'Diare'],
            ['kode_sakit' => 'S07', 'deskripsi_sakit' => 'Muntah', 'nama_sakit' => 'Muntah'],
            ['kode_sakit' => 'S08', 'deskripsi_sakit' => 'Pilek', 'nama_sakit' => 'Pilek'],
            ['kode_sakit' => 'S09', 'deskripsi_sakit' => 'Sakit Tenggorokan', 'nama_sakit' => 'Sakit Tenggorokan'],
            ['kode_sakit' => 'S10', 'deskripsi_sakit' => 'Sakit Gigi', 'nama_sakit' => 'Sakit Gigi'],
            ['kode_sakit' => 'S11', 'deskripsi_sakit' => 'Diabetes', 'nama_sakit' => 'Diabetes'],
            ['kode_sakit' => 'S12', 'deskripsi_sakit' => 'Hipertensi', 'nama_sakit' => 'Hipertensi'],
            ['kode_sakit' => 'S13', 'deskripsi_sakit' => 'Asma', 'nama_sakit' => 'Asma'],
            ['kode_sakit' => 'S14', 'deskripsi_sakit' => 'Alergi', 'nama_sakit' => 'Alergi'],
            ['kode_sakit' => 'S15', 'deskripsi_sakit' => 'Migrain', 'nama_sakit' => 'Migrain'],
        ];

        foreach ($sakitData as $sakit) {
            Sakit::create($sakit);
        }
    }
}
