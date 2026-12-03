<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataMahasiswa extends Model
{
    protected $table = 'datamahasiswa';

    protected $fillable = [
        'nim',
        'angkatan',
        'sks_lulus',
        'status_keaktifan',
        'prodi_id',
        'dosen_nidn',
        'topik_id',
        'kode_ruang',
    ];

    public $timestamps = false;

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_nidn', 'nidn');
    }

    public function topik()
    {
        return $this->belongsTo(TopikBidangIlmu::class, 'topik_id');
    }

    public function ruang()
    {
        return $this->belongsTo(Ruang::class, 'kode_ruang', 'kode_ruang');
    }
}