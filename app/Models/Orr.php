<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orr extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_arsip',
        'divisi',
        'tahun',
        'periode',
        'dokumen',
        'pic',
    ];
}
