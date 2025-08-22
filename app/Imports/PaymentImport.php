<?php

namespace App\Imports;

use App\Models\Payment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class PaymentImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Skip jika semua kolom kosong
            if (
                empty($row['arsip']) &&
                empty($row['tanggal_pembuatan']) &&
                empty($row['jenis_dokumen']) &&
                empty($row['no_referensi']) &&
                empty($row['nilai']) &&
                empty($row['dokumen'])
            ) {
                continue;
            }

            // Format tanggal
            $tanggal = null;
            if (!empty($row['tanggal_pembuatan'])) {
                try {
                    if (is_numeric($row['tanggal_pembuatan'])) {
                        $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_pembuatan'])->format('Y-m-d');
                    } else {
                        $tanggal = Carbon::parse($row['tanggal_pembuatan'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tanggal = null;
                }
            }

            Payment::create([
                'arsip'                  => $row['arsip'] ?? null,
                'tanggal_pembuatan'      => $tanggal,
                'jenis_dokumen'          => $row['jenis_dokumen'] ?? null,
                'no_referensi'           => $row['no_referensi'] ?? null,
                'nilai'                  => $row['nilai'] ?? null,
                'keterangan_pembayaran'  => $row['keterangan_pembayaran'] ?? null,
                'dokumen'                => $row['dokumen'] ?? null,
                'disetujui'              => $row['disetujui'] ?? null,
                'pencairan_pengembalian' => $row['pencairan_pengembalian'] ?? null,
                'ket'                    => $row['ket'] ?? null,
            ]);
        }
    }
}
