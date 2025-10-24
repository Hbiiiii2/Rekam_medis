<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResepObat extends Model
{
    use HasFactory;
   
    protected $table = 'resep_obat';

    public $incrementing = true;
    public $timestamps = false;


    protected $fillable =[
        'no_rm',
        'kode_obat',
        'dosis',
        
    ];

    public function obat(){
        return $this->belongsTo(Obat::class, 'kode_obat', 'kode_obat');
    }

    public function pemeriksaan(){
        return $this->belongsTo(Pemeriksaan::class, 'no_rm', 'no_rm');
    }
}
