<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'arsip',
        'tanggal_pembuatan',
        'jenis_dokumen',
        'no_referensi',
        'nilai',
        'keterangan_pembayaran',
        'dokumen',
        'disetujui',
        'pencairan_pengembalian',
        'ket',
    ];
}
