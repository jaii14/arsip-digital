<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Payment::select(
            'arsip',
            'tanggal_pembuatan',
            'jenis_dokumen',
            'no_referensi',
            'nilai',
            'keterangan_pembayaran',
            'dokumen',
            'disetujui',
            'pencairan_pengembalian',
            'ket'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Arsip',
            'Tanggal Pembuatan',
            'Jenis Dokumen',
            'No Referensi',
            'Nilai',
            'Keterangan Pembayaran',
            'Dokumen',
            'Disetujui',
            'Pencairan/Pengembalian',
            'Keterangan',
        ];
    }
}
