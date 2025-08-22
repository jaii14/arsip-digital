<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ski extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_arsip',
        'nama',
        'nik',
        'tahun',
        'dokumen',
        'pic',
    ];
}
