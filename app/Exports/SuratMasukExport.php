<?php

namespace App\Exports;

use App\Models\SuratMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SuratMasukExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return SuratMasuk::select(
            'nomor_arsip',
            'nomor_surat',
            'tanggal_surat',
            'perihal',
            'dari',
            'tujuan',
            'dokumen',
            'klasifikasi',
            'pic'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Arsip',
            'Nomor Surat',
            'Tanggal Surat',
            'Perihal',
            'Dari',
            'Tujuan',
            'Dokumen',
            'Klasifikasi',
            'PIC',
        ];
    }
}
