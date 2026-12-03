<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';
    const UPDATED_AT = null;

    protected $fillable = [
        'nama_prodi',
        'kode_prodi',
        'jenjang',
    ];

    public function mahasiswas()
    {
        return $this->hasMany(DataMahasiswa::class, 'prodi_id');
    }
}