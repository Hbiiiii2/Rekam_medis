<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dokter;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokterData = [
            ['kode_dokter' => 'D01', 'nama_dokter' => 'Dr. Zurmaini'],
            ['kode_dokter' => 'D02', 'nama_dokter' => 'Dr. Ahmad Fauzi'],
            ['kode_dokter' => 'D03', 'nama_dokter' => 'Dr. Siti Rahayu'],
            ['kode_dokter' => 'D04', 'nama_dokter' => 'Dr. Budi Santoso'],
            ['kode_dokter' => 'D05', 'nama_dokter' => 'Dr. Maria Magdalena'],
            ['kode_dokter' => 'D06', 'nama_dokter' => 'Dr. John Smith'],
            ['kode_dokter' => 'D07', 'nama_dokter' => 'Dr. Sarah Johnson'],
            ['kode_dokter' => 'D08', 'nama_dokter' => 'Dr. Michael Brown'],
            ['kode_dokter' => 'D09', 'nama_dokter' => 'Dr. Lisa Wilson'],
            ['kode_dokter' => 'D10', 'nama_dokter' => 'Dr. David Lee'],
        ];

        foreach ($dokterData as $dokter) {
            Dokter::create($dokter);
        }
    }
}
