<?php

namespace App\Exports;

use App\Models\Mutasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MutasiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Mutasi::select(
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
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Arsip',
            'Nomor Surat',
            'Tanggal Surat',
            'Nama',
            'NIK',
            'Jabatan',
            'Level',
            'Unit Kerja Lama',
            'Unit Kerja Baru',
            'TMT',
            'Dokumen',
            'PIC',
        ];
    }
}
