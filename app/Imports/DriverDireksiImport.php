<?php

namespace App\Imports;

use App\Models\DriverDireksi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class DriverDireksiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
{
    // Pastikan no_arsip ada isinya
    if (!isset($row['no_arsip']) || trim($row['no_arsip']) === '') {
        return null;
    }

    $tanggal = null;
    if (!empty($row['tanggal_pembuatan'])) {
        try {
            if (is_numeric($row['tanggal_pembuatan'])) {
                $tanggal = Carbon::instance(
                    Date::excelToDateTimeObject($row['tanggal_pembuatan'])
                )->format('Y-m-d');
            } else {
                $tanggal = Carbon::parse($row['tanggal_pembuatan'])->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $tanggal = null;
        }
    }

    return new DriverDireksi([
        'no_arsip' => trim($row['no_arsip']),
        'tanggal_pembuatan' => $tanggal,
        'jenis_dokumen' => $row['jenis_dokumen'] ?? null,
        'no_referensi_pd_sap' => $row['no_referensi_pd_sap'] ?? null,
        'nilai' => $row['nilai'] ?? null,
        'keterangan_pembayaran' => $row['keterangan_pembayaran'] ?? null,
        'dokumen' => $row['dokumen'] ?? null,
        'disetujui' => $row['disetujui'] ?? null,
        'pencairan' => $row['pencairan'] ?? null,
        'ket' => $row['ket'] ?? null,
    ]);
}

}
