<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

    protected $fillable = [
        'nama',
        'telp',
        'email',
        'alamat',
        'asal_instansi',
        'karyawan_id',
        'keperluan',
    ];

    public function karyawan ()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
