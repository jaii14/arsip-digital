<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverDireksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_arsip',
        'tanggal_pembuatan',
        'jenis_dokumen',
        'no_referensi_pd_sap',
        'nilai',
        'keterangan_pembayaran',
        'dokumen',
        'disetujui',
        'pencairan',
        'ket',
    ];
}
