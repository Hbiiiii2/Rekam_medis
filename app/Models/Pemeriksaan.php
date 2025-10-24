<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;
    protected $table = 'pemeriksaan';
    public $incrementing = false;
    public $primaryKey = 'no_rm';
    public $keyType = 'string';
    public $timestamps = false;

    protected $fillable =[
        'no_rm',
        'tgl_pemeriksaan',
        'no_pasien',
        'kode_dokter',
        'kode_sakit',
    ];

    public function resepobat(){
        return $this->hasMany(ResepObat::class, 'no_rm', 'no_rm');
    }

    public function dokter(){
        return $this->belongsTo(Dokter::class, 'kode_dokter', 'kode_dokter');
    }

    public function pasien(){
        return $this->belongsTo(Pasien::class, 'no_pasien', 'no_pasien');
    }

    public function sakit(){
        return $this->belongsTo(Sakit::class, 'kode_sakit', 'kode_sakit');
    }

    // public function obat(){
    //     return $this->belongsTo(Obat::class,'nama_obat');
    // }
}
