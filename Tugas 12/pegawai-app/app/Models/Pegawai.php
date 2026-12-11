<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawais';     // nama tabel, sesuai migration
    protected $primaryKey = 'id';      // kolom primary key
    protected $fillable = [            // kolom yang boleh diisi lewat create()
        'nama',
        'posisi',
        'gaji',
    ];
}