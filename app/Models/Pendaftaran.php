<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
        'alamat_web',
        'email',
        'kecamatan',
        'latitude',
        'longitude',
    ];
}
