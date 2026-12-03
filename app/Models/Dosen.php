<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'Modul_Dosen_Pembimbing';
    protected $primaryKey = 'nidn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nidn', 'nama_dosen', 'email', 'bidang_keahlian'];

    public function mahasiswas()
    {
        return $this->hasMany(DataMahasiswa::class, 'dosen_nidn', 'nidn');
    }
}