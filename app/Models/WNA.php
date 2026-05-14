<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WNA extends Model
{
    protected $table = 'wna';

    protected $fillable = [
        'no_paspor',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'kewarganegaraan',
        'jenis',
        'masa_berlaku_dokim',
        'tujuan',
        'alamat',
        'kabupaten',
        'nama_penjamin',
        'alamat_penjamin',
        'keterangan'
    ];
}