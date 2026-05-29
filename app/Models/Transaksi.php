<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'anggota_id',
        'buku_id',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'kode_peminjaman',     
        'tanggal_jatuh_tempo'  
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public static function generateKode()
    {
        return 'PJM-' . date('Ymd') . '-' . rand(1000, 9999);
    }
}