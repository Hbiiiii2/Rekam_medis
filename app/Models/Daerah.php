<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daerah extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table= 'daerah';


    protected $fillable = [
       'kode_pos',
       'kelurahan',
       'kecamatan',
       'wilayah'
    ];

    public function pasien(){
        return $this->hasMany(Pasien::class, 'kode_pos', 'kode_pos');
    }
}
