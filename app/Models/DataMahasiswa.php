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
        'status_keaktifan'
    ];

    public $timestamps = false;
}
