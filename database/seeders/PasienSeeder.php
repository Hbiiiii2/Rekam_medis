<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pasienData = [
            [
                'no_pasien' => 'P001',
                'nama_pasien' => 'John Doe',
                'telepon' => '08123456789',
                'jalan' => 'Jl. Merdeka No. 123',
                'kode_pos' => '10110',
                'wilayah' => 'Jakarta Pusat'
            ],
            [
                'no_pasien' => 'P002',
                'nama_pasien' => 'Jane Smith',
                'telepon' => '08123456790',
                'jalan' => 'Jl. Sudirman No. 456',
                'kode_pos' => '12110',
                'wilayah' => 'Jakarta Selatan'
            ],
            [
                'no_pasien' => 'P003',
                'nama_pasien' => 'Ahmad Fauzi',
                'telepon' => '08123456791',
                'jalan' => 'Jl. Thamrin No. 789',
                'kode_pos' => '10120',
                'wilayah' => 'Jakarta Pusat'
            ],
            [
                'no_pasien' => 'P004',
                'nama_pasien' => 'Siti Rahayu',
                'telepon' => '08123456792',
                'jalan' => 'Jl. Gatot Subroto No. 321',
                'kode_pos' => '12120',
                'wilayah' => 'Jakarta Selatan'
            ],
            [
                'no_pasien' => 'P005',
                'nama_pasien' => 'Budi Santoso',
                'telepon' => '08123456793',
                'jalan' => 'Jl. HR Rasuna Said No. 654',
                'kode_pos' => '13110',
                'wilayah' => 'Jakarta Timur'
            ],
            [
                'no_pasien' => '1234-PO-IV-300',
                'nama_pasien' => 'Bachtiar Jose',
                'telepon' => '08123456794',
                'jalan' => 'Jl. Kebon Jeruk No. 987',
                'kode_pos' => '11110',
                'wilayah' => 'Jakarta Barat'
            ],
            [
                'no_pasien' => 'P007',
                'nama_pasien' => 'Maria Magdalena',
                'telepon' => '08123456795',
                'jalan' => 'Jl. Kelapa Gading No. 147',
                'kode_pos' => '14110',
                'wilayah' => 'Jakarta Utara'
            ],
            [
                'no_pasien' => 'P008',
                'nama_pasien' => 'David Lee',
                'telepon' => '08123456796',
                'jalan' => 'Jl. Pluit No. 258',
                'kode_pos' => '14510',
                'wilayah' => 'Jakarta Utara'
            ],
            [
                'no_pasien' => 'P009',
                'nama_pasien' => 'Lisa Wilson',
                'telepon' => '08123456797',
                'jalan' => 'Jl. Kemang No. 369',
                'kode_pos' => '12510',
                'wilayah' => 'Jakarta Selatan'
            ],
            [
                'no_pasien' => 'P010',
                'nama_pasien' => 'Michael Brown',
                'telepon' => '08123456798',
                'jalan' => 'Jl. Palmerah No. 741',
                'kode_pos' => '11310',
                'wilayah' => 'Jakarta Barat'
            ],
        ];

        foreach ($pasienData as $pasien) {
            Pasien::create($pasien);
        }
    }
}
