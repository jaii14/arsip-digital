<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Smm extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_arsip',
        'kode',
        'tahun',
        'judul_dokumen',
        'dokumen',
        'pic',
    ];
}
