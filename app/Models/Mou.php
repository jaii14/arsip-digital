<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mou extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_arsip',
        'tanggal_dokumen',
        'nama_dokumen',
        'jenis',
        'dokumen',
        'pic',
    ];
}
    