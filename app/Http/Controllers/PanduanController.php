<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanduanController extends Controller
{
    public function index()
    {
        return view('pages.panduan');
    }
    
    public function show($slug)
    {
        // Define panduan content based on slug
        $panduanContent = $this->getPanduanContent($slug);
        
        if (!$panduanContent) {
            abort(404);
        }
        
        // Return JSON response for AJAX requests
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($panduanContent);
        }
        
        // Return view with panduan content
        return view('pages.panduan-detail', compact('panduanContent'));
    }
    
    private function getPanduanContent($slug)
    {
        $panduanData = [
            'cara-upload-dokumen' => [
                'title' => 'Cara Upload Dokumen',
                'content' => '
                    <div class="panduan-content">
                        <ol class="panduan-steps">
                            <li>Klik tombol "Upload Dokumen" pada halaman yang diinginkan</li>
                            <li>Pilih file dokumen dari komputer Anda (format PDF, DOC, atau DOCX)</li>
                            <li>Isi informasi dokumen seperti judul, kategori, dan deskripsi</li>
                            <li>Pastikan ukuran file tidak melebihi 10MB</li>
                            <li>Klik "Simpan" untuk mengunggah dokumen</li>
                            <li>Tunggu hingga proses upload selesai dan dokumen berhasil tersimpan</li>
                        </ol>
                        <div class="panduan-note">
                            <strong>Catatan:</strong> Pastikan koneksi internet stabil saat mengunggah dokumen berukuran besar.
                        </div>
                    </div>
                '
            ],
            'mengelola-surat-masuk' => [
                'title' => 'Mengelola Surat Masuk',
                'content' => '
                    <div class="panduan-content">
                        <ol class="panduan-steps">
                            <li>Masuk ke halaman "Surat Masuk" dari menu utama</li>
                            <li>Klik "Tambah Surat Masuk" untuk menambah surat baru</li>
                            <li>Isi data surat seperti nomor surat, pengirim, dan tanggal surat</li>
                            <li>Upload file surat dalam format PDF</li>
                            <li>Pilih kategori dan prioritas surat</li>
                            <li>Klik "Simpan" untuk menyimpan data surat masuk</li>
                            <li>Surat akan muncul dalam daftar dan dapat diakses kapan saja</li>
                        </ol>
                        <div class="panduan-note">
                            <strong>Tips:</strong> Gunakan nama file yang deskriptif untuk memudahkan pencarian.
                        </div>
                    </div>
                '
            ],
            'membuat-arsip-baru' => [
                'title' => 'Membuat Arsip Baru',
                'content' => '
                    <div class="panduan-content">
                        <ol class="panduan-steps">
                            <li>Pilih kategori arsip yang sesuai dari menu</li>
                            <li>Klik tombol "Buat Arsip Baru"</li>
                            <li>Isi informasi lengkap arsip termasuk judul dan deskripsi</li>
                            <li>Upload dokumen pendukung jika diperlukan</li>
                            <li>Tentukan level akses dan izin dokumen</li>
                            <li>Preview arsip sebelum menyimpan</li>
                            <li>Klik "Simpan" untuk membuat arsip baru</li>
                        </ol>
                        <div class="panduan-note">
                            <strong>Penting:</strong> Pastikan semua informasi sudah benar sebelum menyimpan arsip.
                        </div>
                    </div>
                '
            ]
        ];
        
        return $panduanData[$slug] ?? null;
    }
}