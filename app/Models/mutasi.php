<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_arsip',
        'nomor_surat',
        'tanggal_surat',
        'nama',
        'nik',
        'jabatan',
        'level',
        'unit_kerja_lama',
        'unit_kerja_baru',
        'tmt',
        'dokumen',
        'pic',
    ];
}
