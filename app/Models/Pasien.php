<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';
    protected $primaryKey = 'no_pasien';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
       'no_pasien',
       'nama_pasien',
       'jalan',
       'kode_pos',
       'telepon',
       'wilayah'
    ];

    // Menggunakan created_at sebagai tgl_pendaftaran
    public function getTglPendaftaranAttribute()
    {
        return $this->created_at;
    }

    public function daerah(){
        return $this->belongsTo(Daerah::class, 'kode_pos', 'kode_pos');
    }

    public function pemeriksaan(){
        return $this->hasMany(Pemeriksaan::class, 'no_pasien', 'no_pasien');
    }
}
