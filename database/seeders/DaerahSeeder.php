<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Daerah;

class DaerahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daerahData = [
            // Jakarta
            ['kode_pos' => '10110', 'kelurahan' => 'Gambir', 'kecamatan' => 'Gambir', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10120', 'kelurahan' => 'Menteng', 'kecamatan' => 'Menteng', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10130', 'kelurahan' => 'Sawah Besar', 'kecamatan' => 'Sawah Besar', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10210', 'kelurahan' => 'Kemayoran', 'kecamatan' => 'Kemayoran', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10220', 'kelurahan' => 'Senen', 'kecamatan' => 'Senen', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10310', 'kelurahan' => 'Cempaka Putih', 'kecamatan' => 'Cempaka Putih', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10320', 'kelurahan' => 'Johar Baru', 'kecamatan' => 'Johar Baru', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10410', 'kelurahan' => 'Tanah Abang', 'kecamatan' => 'Tanah Abang', 'wilayah' => 'Jakarta Pusat'],
            ['kode_pos' => '10420', 'kelurahan' => 'Menteng Atas', 'kecamatan' => 'Setiabudi', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '10510', 'kelurahan' => 'Kebon Kelapa', 'kecamatan' => 'Gambir', 'wilayah' => 'Jakarta Pusat'],
            
            // Jakarta Selatan
            ['kode_pos' => '12110', 'kelurahan' => 'Kebayoran Baru', 'kecamatan' => 'Kebayoran Baru', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12120', 'kelurahan' => 'Kramat Pela', 'kecamatan' => 'Kebayoran Baru', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12130', 'kelurahan' => 'Gandaria Selatan', 'kecamatan' => 'Kebayoran Baru', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12210', 'kelurahan' => 'Cilandak', 'kecamatan' => 'Cilandak', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12220', 'kelurahan' => 'Lebak Bulus', 'kecamatan' => 'Cilandak', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12310', 'kelurahan' => 'Pasar Minggu', 'kecamatan' => 'Pasar Minggu', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12320', 'kelurahan' => 'Pejaten', 'kecamatan' => 'Pasar Minggu', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12410', 'kelurahan' => 'Tebet', 'kecamatan' => 'Tebet', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12420', 'kelurahan' => 'Menteng Dalam', 'kecamatan' => 'Tebet', 'wilayah' => 'Jakarta Selatan'],
            ['kode_pos' => '12510', 'kelurahan' => 'Kemang', 'kecamatan' => 'Kebayoran Baru', 'wilayah' => 'Jakarta Selatan'],
            
            // Jakarta Utara
            ['kode_pos' => '14110', 'kelurahan' => 'Kelapa Gading', 'kecamatan' => 'Kelapa Gading', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14120', 'kelurahan' => 'Pegangsaan Dua', 'kecamatan' => 'Kelapa Gading', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14210', 'kelurahan' => 'Koja', 'kecamatan' => 'Koja', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14220', 'kelurahan' => 'Rawa Badak', 'kecamatan' => 'Koja', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14310', 'kelurahan' => 'Cilincing', 'kecamatan' => 'Cilincing', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14320', 'kelurahan' => 'Marunda', 'kecamatan' => 'Cilincing', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14410', 'kelurahan' => 'Pademangan', 'kecamatan' => 'Pademangan', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14420', 'kelurahan' => 'Ancol', 'kecamatan' => 'Pademangan', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14510', 'kelurahan' => 'Penjaringan', 'kecamatan' => 'Penjaringan', 'wilayah' => 'Jakarta Utara'],
            ['kode_pos' => '14520', 'kelurahan' => 'Pluit', 'kecamatan' => 'Penjaringan', 'wilayah' => 'Jakarta Utara'],
            
            // Jakarta Barat
            ['kode_pos' => '11110', 'kelurahan' => 'Kebon Jeruk', 'kecamatan' => 'Kebon Jeruk', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11120', 'kelurahan' => 'Duri Kosambi', 'kecamatan' => 'Cengkareng', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11210', 'kelurahan' => 'Kembangan', 'kecamatan' => 'Kembangan', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11220', 'kelurahan' => 'Meruya Utara', 'kecamatan' => 'Kembangan', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11310', 'kelurahan' => 'Palmerah', 'kecamatan' => 'Palmerah', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11320', 'kelurahan' => 'Slipi', 'kecamatan' => 'Palmerah', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11410', 'kelurahan' => 'Tambora', 'kecamatan' => 'Tambora', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11420', 'kelurahan' => 'Roa Malaka', 'kecamatan' => 'Tambora', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11510', 'kelurahan' => 'Taman Sari', 'kecamatan' => 'Taman Sari', 'wilayah' => 'Jakarta Barat'],
            ['kode_pos' => '11520', 'kelurahan' => 'Mangga Dua Selatan', 'kecamatan' => 'Sawah Besar', 'wilayah' => 'Jakarta Pusat'],
            
            // Jakarta Timur
            ['kode_pos' => '13110', 'kelurahan' => 'Matraman', 'kecamatan' => 'Matraman', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13120', 'kelurahan' => 'Pisangan Baru', 'kecamatan' => 'Matraman', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13210', 'kelurahan' => 'Pulo Gadung', 'kecamatan' => 'Pulo Gadung', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13220', 'kelurahan' => 'Kayu Putih', 'kecamatan' => 'Pulo Gadung', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13310', 'kelurahan' => 'Jatinegara', 'kecamatan' => 'Jatinegara', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13320', 'kelurahan' => 'Cipinang', 'kecamatan' => 'Jatinegara', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13410', 'kelurahan' => 'Duren Sawit', 'kecamatan' => 'Duren Sawit', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13420', 'kelurahan' => 'Malaka Jaya', 'kecamatan' => 'Duren Sawit', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13510', 'kelurahan' => 'Cakung', 'kecamatan' => 'Cakung', 'wilayah' => 'Jakarta Timur'],
            ['kode_pos' => '13520', 'kelurahan' => 'Rawa Terate', 'kecamatan' => 'Cakung', 'wilayah' => 'Jakarta Timur'],
            
            // Bandung
            ['kode_pos' => '40111', 'kelurahan' => 'Braga', 'kecamatan' => 'Sumur Bandung', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40112', 'kelurahan' => 'Merdeka', 'kecamatan' => 'Sumur Bandung', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40113', 'kelurahan' => 'Kebon Pisang', 'kecamatan' => 'Sumur Bandung', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40114', 'kelurahan' => 'Babakan Ciamis', 'kecamatan' => 'Sumur Bandung', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40115', 'kelurahan' => 'Citarum', 'kecamatan' => 'Bandung Wetan', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40116', 'kelurahan' => 'Tamansari', 'kecamatan' => 'Bandung Wetan', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40117', 'kelurahan' => 'Cihapit', 'kecamatan' => 'Bandung Wetan', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40118', 'kelurahan' => 'Cipaganti', 'kecamatan' => 'Coblong', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40119', 'kelurahan' => 'Dago', 'kecamatan' => 'Coblong', 'wilayah' => 'Bandung'],
            ['kode_pos' => '40120', 'kelurahan' => 'Lebak Siliwangi', 'kecamatan' => 'Coblong', 'wilayah' => 'Bandung'],
            
            // Surabaya
            ['kode_pos' => '60111', 'kelurahan' => 'Ketabang', 'kecamatan' => 'Genteng', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60112', 'kelurahan' => 'Genteng', 'kecamatan' => 'Genteng', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60113', 'kelurahan' => 'Kapasari', 'kecamatan' => 'Genteng', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60114', 'kelurahan' => 'Peneleh', 'kecamatan' => 'Genteng', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60115', 'kelurahan' => 'Keputran', 'kecamatan' => 'Tegalsari', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60116', 'kelurahan' => 'Wonokromo', 'kecamatan' => 'Wonokromo', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60117', 'kelurahan' => 'Jagir', 'kecamatan' => 'Wonokromo', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60118', 'kelurahan' => 'Ngagel', 'kecamatan' => 'Wonokromo', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60119', 'kelurahan' => 'Sawahan', 'kecamatan' => 'Sawahan', 'wilayah' => 'Surabaya'],
            ['kode_pos' => '60120', 'kelurahan' => 'Putat Jaya', 'kecamatan' => 'Sawahan', 'wilayah' => 'Surabaya'],
        ];

        foreach ($daerahData as $daerah) {
            Daerah::create($daerah);
        }
    }
}