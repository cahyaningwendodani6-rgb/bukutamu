<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
    ];

    public function tamu ()
    {
        return $this->hasMany(Tamu::class);
    }
}
