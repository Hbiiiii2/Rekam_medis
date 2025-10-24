<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sakit extends Model
{
    use HasFactory;

    protected $table = 'sakit';
    protected $primaryKey = 'kode_sakit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_sakit',
        'deskripsi_sakit',
        'nama_sakit'
    ];

    public function pemeriksaan()
    {
        return $this->hasMany(Pemeriksaan::class, 'kode_sakit', 'kode_sakit');
    }
}
