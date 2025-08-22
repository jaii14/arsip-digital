<?php

namespace App\Exports;

use App\Models\Duka;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DukaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Duka::select('nomor_arsip', 'nomor_surat', 'tanggal_surat', 'uraian', 'dokumen')->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Arsip',
            'Nomor Surat',
            'Tanggal Surat',
            'Uraian',
            'Dokumen',
        ];
        
    }
    
}
