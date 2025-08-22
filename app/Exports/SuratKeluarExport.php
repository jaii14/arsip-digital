<?php

namespace App\Exports;

use App\Models\SuratKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SuratKeluarExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return SuratKeluar::select(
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
