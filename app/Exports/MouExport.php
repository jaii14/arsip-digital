<?php

namespace App\Exports;

use App\Models\Mou;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MouExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Mou::select(
            'nomor_arsip',
            'tanggal_dokumen',
            'nama_dokumen',
            'jenis',
            'dokumen',
            'pic'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Arsip',
            'Tanggal Dokumen',
            'Nama Dokumen',
            'Jenis',
            'Dokumen',
            'PIC',
        ];
    }
}
