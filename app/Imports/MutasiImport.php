<?php

namespace App\Imports;

use App\Models\Mutasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class MutasiImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Cek apakah semua kolom kosong → skip
            if (
                empty($row['nomor_arsip']) &&
                empty($row['nomor_surat']) &&
                empty($row['tanggal_surat']) &&
                empty($row['nama']) &&
                empty($row['nik']) &&
                empty($row['jabatan']) &&
                empty($row['level']) &&
                empty($row['unit_kerja_lama']) &&
                empty($row['unit_kerja_baru']) &&
                empty($row['tmt']) &&
                empty($row['dokumen']) &&
                empty($row['pic']) 
            ) {
                continue;
            }

            // Format tanggal surat
            $tanggalSurat = null;
            if (!empty($row['tanggal_surat'])) {
                try {
                    if (is_numeric($row['tanggal_surat'])) {
                        $tanggalSurat = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_surat'])->format('Y-m-d');
                    } else {
                        $tanggalSurat = Carbon::parse($row['tanggal_surat'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tanggalSurat = null;
                }
            }

            // Format TMT
            $tmt = null;
            if (!empty($row['tmt'])) {
                try {
                    if (is_numeric($row['tmt'])) {
                        $tmt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tmt'])->format('Y-m-d');
                    } else {
                        $tmt = Carbon::parse($row['tmt'])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $tmt = null;
                }
            }

            // Simpan hanya jika ada data penting
            Mutasi::create([
                'nomor_arsip'     => $row['nomor_arsip'] ?? null,
                'nomor_surat'     => $row['nomor_surat'] ?? null,
                'tanggal_surat'   => $tanggalSurat,
                'nama'            => $row['nama'] ?? null,
                'nik'             => $row['nik'] ?? null,
                'jabatan'         => $row['jabatan'] ?? null,
                'level'           => $row['level'] ?? null,
                'unit_kerja_lama' => $row['unit_kerja_lama'] ?? null,
                'unit_kerja_baru' => $row['unit_kerja_baru'] ?? null,
                'tmt'             => $tmt,
                'dokumen'         => $row['dokumen'] ?? null,
                'pic'             => $row['pic'] ?? null,
            ]);
        }
    }
}

