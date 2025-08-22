<?php

namespace App\Imports;

use App\Models\SuratKeluar;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class SuratKeluarImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Skip jika semua kolom kosong
            if (
                empty($row['nomor_arsip']) &&
                empty($row['nomor_surat']) &&
                empty($row['tanggal_surat']) &&
                empty($row['perihal']) &&
                empty($row['dari']) &&
                empty($row['tujuan']) &&
                empty($row['dokumen'])
            ) {
                continue;
            }

            // Format tanggal
            $tanggal = null;
            if (!empty($row['tanggal_surat'])) {
                try {
                    if (is_numeric($row['tanggal_surat'])) {
                        $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_surat'])->format('Y-m-d');
                    } else {
                        $tanggal = Carbon::parse($row['tanggal_surat'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tanggal = null;
                }
            }

            SuratKeluar::create([
                'nomor_arsip'   => $row['nomor_arsip'] ?? null,
                'nomor_surat'   => $row['nomor_surat'] ?? null,
                'tanggal_surat' => $tanggal,
                'perihal'       => $row['perihal'] ?? null,
                'dari'          => $row['dari'] ?? null,
                'tujuan'        => $row['tujuan'] ?? null,
                'dokumen'       => $row['dokumen'] ?? null,
                'klasifikasi'   => $row['klasifikasi'] ?? null,
                'pic'           => $row['pic'] ?? null,
            ]);
        }
    }
}
