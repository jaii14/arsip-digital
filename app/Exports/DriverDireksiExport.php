<?php

namespace App\Exports;

use App\Models\DriverDireksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class DriverDireksiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return DriverDireksi::select(
            'no_arsip',
            'tanggal_pembuatan',
            'jenis_dokumen',
            'no_referensi_pd_sap',
            'nilai',
            'keterangan_pembayaran',
            'dokumen',
            'disetujui',
            'pencairan',
            'ket'
        )
        ->get()
        ->map(function ($item) {
            // Format tanggal_pembuatan menjadi d-m-Y
            $item->tanggal_pembuatan = Carbon::parse($item->tanggal_pembuatan)->format('d-m-Y');
            return $item;
        });
    }

    public function headings(): array
    {
        return [
            'No Arsip',
            'Tanggal Pembuatan',
            'Jenis Dokumen',
            'No Referensi PD SAP',
            'Nilai',
            'Keterangan Pembayaran',
            'Dokumen',
            'Disetujui',
            'Pencairan',
            'Keterangan'
        ];
    }
}
