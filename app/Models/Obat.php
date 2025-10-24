<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;


    protected $table = 'obat';
    protected $primaryKey = 'kode_obat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;


    protected $fillable =[
        'resep_id',
        'kode_obat',
        'nama_obat'
    ];

    public function resepobat(){
        return $this->hasMany(ResepObat::class, 'kode_obat', 'kode_obat');
    }
}
