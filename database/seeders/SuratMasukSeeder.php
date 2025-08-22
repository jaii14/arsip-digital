<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuratMasuk;
use Carbon\Carbon;

class SuratMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleData = [
            [
                'no_arsip' => '001',
                'no_surat' => 'SM/001/2024',
                'tanggal_surat' => Carbon::now()->subDays(5),
                'perihal' => 'Undangan Rapat Koordinasi Keuangan Triwulan I',
                'dari' => 'Dinas Pendidikan Kota',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Internal',
                'pic' => 'Rangga',
                'dokumen' => null
            ],
            [
                'no_arsip' => '002',
                'no_surat' => 'SM/002/2024',
                'tanggal_surat' => Carbon::now()->subDays(4),
                'perihal' => 'Laporan Hasil Audit Keuangan Semester II Tahun 2023',
                'dari' => 'BPKP Provinsi',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Eksternal',
                'pic' => 'Rangga',
                'dokumen' => null
            ],
            [
                'no_arsip' => '003',
                'no_surat' => 'SM/003/2024',
                'tanggal_surat' => Carbon::now()->subDays(3),
                'perihal' => 'Surat Rahasia Terkait Investigasi Keuangan',
                'dari' => 'Auditor Internal',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Rahasia',
                'pic' => 'Rangga',
                'dokumen' => null
            ],
            [
                'no_arsip' => '004',
                'no_surat' => 'SM/004/2024',
                'tanggal_surat' => Carbon::now()->subDays(2),
                'perihal' => 'Permohonan Data Keuangan untuk Pelaporan Pajak',
                'dari' => 'Konsultan Pajak PT. ABC',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Eksternal',
                'pic' => 'Rangga',
                'dokumen' => null
            ],
            [
                'no_arsip' => '005',
                'no_surat' => 'SM/005/2024',
                'tanggal_surat' => Carbon::now()->subDays(1),
                'perihal' => 'Pemberitahuan Perubahan Prosedur Pengelolaan Kas',
                'dari' => 'Direktur Utama',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Internal',
                'pic' => 'Rangga',
                'dokumen' => null
            ],
            [
                'no_arsip' => '006',
                'no_surat' => 'SM/006/2024',
                'tanggal_surat' => Carbon::now(),
                'perihal' => 'Undangan Workshop Perencanaan Anggaran 2025',
                'dari' => 'Kementerian Keuangan RI',
                'tujuan' => 'Direktur Keuangan & SDM',
                'klasifikasi' => 'Eksternal',
                'pic' => 'Rangga',
                'dokumen' => null
            ]
        ];

        foreach ($sampleData as $data) {
            SuratMasuk::create($data);
        }
    }
}