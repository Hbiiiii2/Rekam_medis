<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obatData = [
            ['kode_obat' => 'OB001', 'nama_obat' => 'Paracetamol'],
            ['kode_obat' => 'OB002', 'nama_obat' => 'Amoxicillin'],
            ['kode_obat' => 'OB003', 'nama_obat' => 'Ibuprofen'],
            ['kode_obat' => 'OB004', 'nama_obat' => 'Cetirizine'],
            ['kode_obat' => 'OB005', 'nama_obat' => 'Omeprazole'],
            ['kode_obat' => 'OB006', 'nama_obat' => 'Metformin'],
            ['kode_obat' => 'OB007', 'nama_obat' => 'Losartan'],
            ['kode_obat' => 'OB008', 'nama_obat' => 'Salbutamol'],
            ['kode_obat' => 'OB009', 'nama_obat' => 'Loratadine'],
            ['kode_obat' => 'OB010', 'nama_obat' => 'Dexamethasone'],
            ['kode_obat' => 'OB011', 'nama_obat' => 'Ciprofloxacin'],
            ['kode_obat' => 'OB012', 'nama_obat' => 'Furosemide'],
            ['kode_obat' => 'OB013', 'nama_obat' => 'Warfarin'],
            ['kode_obat' => 'OB014', 'nama_obat' => 'Digoxin'],
            ['kode_obat' => 'OB015', 'nama_obat' => 'Insulin'],
        ];

        foreach ($obatData as $obat) {
            Obat::create($obat);
        }
    }
}
