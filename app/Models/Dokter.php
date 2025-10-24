<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;
    
    protected $table = 'dokter';
    protected $primaryKey = 'kode_dokter';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    

    protected $fillable = [
       'kode_dokter',
       'nama_dokter',
    ];

    public function pemeriksaan(){
        return $this->hasMany(Pemeriksaan::class, 'kode_dokter', 'kode_dokter');
    }
}
