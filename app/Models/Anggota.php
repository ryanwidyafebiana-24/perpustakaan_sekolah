<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = [

        'nama',
        'kelas',
        'alamat'

    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}