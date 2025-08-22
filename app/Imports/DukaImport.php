<?php

namespace App\Imports;

use App\Models\Duka;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class DukaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Cek apakah semua kolom kosong → skip
            if (
                empty($row['nomor_arsip']) &&
                empty($row['nomor_surat']) &&
                empty($row['tanggal_surat']) &&
                empty($row['perihal']) &&
                empty($row['dokumen'])
            ) {
                continue;
            }

            // Format tanggal jika ada
            $tanggal = null;
            if (!empty($row['tanggal_surat'])) {
                try {
                    // Cek apakah tanggal berupa angka excel
                    if (is_numeric($row['tanggal_surat'])) {
                        $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_surat'])->format('Y-m-d');
                    } else {
                        $tanggal = Carbon::parse($row['tanggal_surat'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tanggal = null;
                }
            }

            // Simpan hanya jika ada minimal 1 data penting
            Duka::create([
                'nomor_arsip'   => $row['nomor_arsip'] ?? null,
                'nomor_surat'   => $row['nomor_surat'] ?? null,
                'tanggal_surat' => $tanggal,
                'uraian'        => $row['uraian'] ?? null,
                'dokumen'       => $row['dokumen'] ?? null,
            ]);
        }
    }
}
