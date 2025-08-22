<?php

namespace App\Imports;

use App\Models\Mou;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class MouImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Skip jika semua kolom kosong
            if (
                empty($row['nomor_arsip']) &&
                empty($row['tanggal_dokumen']) &&
                empty($row['nama_dokumen']) &&
                empty($row['jenis']) &&
                empty($row['dokumen']) &&
                empty($row['pic'])
            ) {
                continue;
            }

            // Format tanggal jika ada
            $tanggal = null;
            if (!empty($row['tanggal_dokumen'])) {
                try {
                    if (is_numeric($row['tanggal_dokumen'])) {
                        $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_dokumen'])->format('Y-m-d');
                    } else {
                        $tanggal = Carbon::parse($row['tanggal_dokumen'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tanggal = null;
                }
            }

            // Simpan data
            Mou::create([
                'nomor_arsip'     => $row['nomor_arsip'] ?? null,
                'tanggal_dokumen' => $tanggal,
                'nama_dokumen'    => $row['nama_dokumen'] ?? null,
                'jenis'           => $row['jenis'] ?? null,
                'dokumen'         => $row['dokumen'] ?? null,
                'pic'             => $row['pic'] ?? null,
            ]);
        }
    }
}
