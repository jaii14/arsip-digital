<?

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display the FAQ page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Data FAQ bisa diambil dari database atau array static
        $faqs = $this->getFaqData();
        
        return view('pages.faq.index', compact('faqs'));
    }
    
    /**
     * Get FAQ data - bisa dipindahkan ke model atau service
     *
     * @return array
     */
    private function getFaqData()
    {
        return [
            [
                'id' => 1,
                'question' => 'Apa itu Sistem Arsip Digital?',
                'answer' => '<strong>Sistem Arsip Digital</strong> adalah platform teknologi modern yang dirancang untuk menggantikan sistem pengarsipan manual tradisional. Sistem ini memungkinkan organisasi untuk:<br><br><strong>Fitur Utama:</strong><ul><li><strong>Digitalisasi Dokumen:</strong> Mengubah dokumen fisik menjadi format digital (PDF, JPG, PNG)</li><li><strong>Penyimpanan Terstruktur:</strong> Mengorganisir dokumen berdasarkan kategori, tanggal, dan metadata</li><li><strong>Pencarian Cepat:</strong> Menemukan dokumen dalam hitungan detik menggunakan kata kunci</li><li><strong>Keamanan Tinggi:</strong> Enkripsi data dan kontrol akses berlapis</li><li><strong>Backup Otomatis:</strong> Perlindungan data dengan sistem cadangan terjadwal</li></ul><br><strong>Manfaat:</strong> Efisiensi waktu hingga 80%, penghematan ruang penyimpanan fisik, dan akses 24/7 dari mana saja.',
                'category' => 'umum'
            ],
            [
                'id' => 2,
                'question' => 'Bagaimana cara mengunggah surat masuk?',
                'answer' => '<strong>Panduan Lengkap Mengunggah Surat Masuk:</strong><br><br><strong>Langkah 1: Akses Menu</strong><ul><li>Login ke sistem dengan akun Anda</li><li>Klik menu "Surat Masuk" di sidebar</li><li>Pilih tombol "Tambah Surat" (ikon +)</li></ul><br><strong>Langkah 2: Isi Informasi Dasar</strong><ul><li><strong>Nomor Surat:</strong> Masukkan nomor sesuai format organisasi</li><li><strong>Tanggal Surat:</strong> Pilih tanggal dari kalender</li><li><strong>Pengirim:</strong> Nama instansi/orang yang mengirim</li><li><strong>Perihal:</strong> Ringkasan isi surat</li><li><strong>Kategori:</strong> Pilih jenis surat (resmi, undangan, dll)</li></ul><br><em>💡 Tips: Gunakan nama file yang deskriptif untuk memudahkan pencarian nantinya.</em>',
                'category' => 'penggunaan'
            ],
            [
                'id' => 3,
                'question' => 'Apakah dokumen saya aman?',
                'answer' => '<strong>Keamanan Dokumen Terjamin 100%</strong><br><br><strong>🔐 Sistem Keamanan Berlapis:</strong><ul><li><strong>Enkripsi AES-256:</strong> Standard militer untuk melindungi data</li><li><strong>SSL Certificate:</strong> Koneksi aman antara browser dan server</li><li><strong>Two-Factor Authentication:</strong> Verifikasi ganda saat login</li><li><strong>Role-Based Access:</strong> Akses terbatas sesuai jabatan</li></ul><br><strong>🏆 Sertifikasi:</strong> Sistem telah memenuhi standar ISO 27001 untuk keamanan informasi.',
                'category' => 'keamanan'
            ],
            [
                'id' => 4,
                'question' => 'Bagaimana cara mencari dokumen tertentu?',
                'answer' => '<strong>Sistem Pencarian Canggih & Multi-Parameter</strong><br><br><strong>🔍 Metode Pencarian:</strong><br><br><strong>1. Pencarian Cepat (Quick Search):</strong><ul><li>Ketik kata kunci di kolom pencarian utama</li><li>Sistem akan mencari di seluruh database</li><li>Hasil muncul dalam hitungan detik</li></ul><br><strong>2. Pencarian Lanjutan (Advanced Search):</strong><ul><li><strong>Nomor Surat:</strong> Cari berdasarkan nomor spesifik</li><li><strong>Rentang Tanggal:</strong> Filter periode tertentu</li><li><strong>Pengirim:</strong> Nama instansi atau person</li></ul>',
                'category' => 'penggunaan'
            ],
            [
                'id' => 5,
                'question' => 'Bisakah saya mengedit dokumen yang sudah diunggah?',
                'answer' => '<strong>Aturan Edit Dokumen untuk Menjaga Integritas Arsip</strong><br><br><strong>✅ Yang BISA Diedit (Metadata):</strong><ul><li><strong>Nomor Surat:</strong> Jika ada kesalahan pengetikan</li><li><strong>Tanggal Surat:</strong> Koreksi tanggal yang salah</li><li><strong>Pengirim:</strong> Perbaikan nama instansi</li><li><strong>Perihal:</strong> Update deskripsi surat</li></ul><br><strong>❌ Yang TIDAK BISA Diedit:</strong><ul><li><strong>File Dokumen Asli:</strong> Untuk menjaga keaslian</li><li><strong>Timestamp Upload:</strong> Record waktu penyimpanan</li></ul>',
                'category' => 'penggunaan'
            ],
            [
                'id' => 6,
                'question' => 'Apa format file yang didukung?',
                'answer' => '<strong>Format File yang Didukung Sistem</strong><br><br><strong>📄 Dokumen:</strong><ul><li><strong>PDF (Portable Document Format) ✅ RECOMMENDED</strong> - Format terbaik untuk dokumen arsip</li><li><strong>DOC/DOCX (Microsoft Word)</strong> - Otomatis dikonversi ke PDF saat upload</li></ul><br><strong>🖼️ Format Gambar:</strong><ul><li><strong>JPEG/JPG:</strong> Untuk foto dokumen, resolusi minimum 300 DPI</li><li><strong>PNG:</strong> Untuk gambar dengan transparansi</li><li><strong>TIFF:</strong> Format arsip profesional</li></ul>',
                'category' => 'teknis'
            ],
            [
                'id' => 7,
                'question' => 'Bagaimana sistem backup dokumen?',
                'answer' => '<strong>Sistem Backup Multi-Layer Enterprise Grade</strong><br><br><strong>🔄 Jadwal Backup Otomatis:</strong><br><br><strong>1. Backup Harian (Daily):</strong><ul><li><strong>Waktu:</strong> Setiap hari pukul 02:00 WIB</li><li><strong>Durasi:</strong> Data 7 hari terakhir</li><li><strong>Lokasi:</strong> Server backup internal</li></ul><br><strong>2. Backup Mingguan (Weekly):</strong><ul><li><strong>Waktu:</strong> Setiap Minggu pukul 01:00 WIB</li><li><strong>Lokasi:</strong> Cloud Storage (AWS S3/Google Cloud)</li></ul>',
                'category' => 'keamanan'
            ],
            [
                'id' => 8,
                'question' => 'Siapa saja yang bisa mengakses sistem ini?',
                'answer' => '<strong>Manajemen Akses & Role-Based Permissions</strong><br><br><strong>👤 Hierarki User dan Hak Akses:</strong><br><br><strong>1. Super Administrator</strong><ul><li><strong>Akses:</strong> 100% seluruh sistem dan data</li><li><strong>Hak:</strong> Create/Read/Update/Delete semua dokumen</li></ul><br><strong>2. Administrator</strong><ul><li><strong>Akses:</strong> Semua dokumen dalam organisasi</li></ul><br><strong>3. Staff</strong><ul><li><strong>Akses:</strong> Dokumen sesuai divisi/departemen</li></ul>',
                'category' => 'keamanan'
            ],
            [
                'id' => 9,
                'question' => 'Bagaimana cara mengunduh dokumen?',
                'answer' => '<strong>Panduan Lengkap Download Dokumen</strong><br><br><strong>📥 Metode Download:</strong><br><br><strong>1. Download Single Document:</strong><ol><li>Cari dan buka dokumen yang diinginkan</li><li>Klik dokumen untuk melihat detail</li><li>Klik tombol "Download" (ikon ⬇️)</li><li>Pilih format download: Original, PDF, atau Watermarked</li></ol><br><strong>2. Bulk Download:</strong><ul><li>Gunakan checkbox untuk pilih beberapa dokumen</li><li>Klik "Actions" > "Download Selected"</li></ul>',
                'category' => 'penggunaan'
            ],
            [
                'id' => 10,
                'question' => 'Apa yang harus dilakukan jika lupa password?',
                'answer' => '<strong>Panduan Reset Password & Account Recovery</strong><br><br><strong>🔄 Metode 1: Self-Service Password Reset</strong><br><br><strong>Langkah-langkah:</strong><ol><li>Klik "Lupa Password" di halaman login</li><li>Masukkan Email/Username yang terdaftar</li><li>Pilih metode verifikasi (Email/SMS/Security Questions)</li><li>Cek email/SMS untuk kode verifikasi</li><li>Buat password baru sesuai policy</li></ol>',
                'category' => 'akun'
            ],
            [
                'id' => 11,
                'question' => 'Berapa lama dokumen disimpan dalam sistem?',
                'answer' => '<strong>Kebijakan Retensi Dokumen & Lifecycle Management</strong><br><br><strong>📅 Klasifikasi Periode Penyimpanan:</strong><br><br><strong>1. Dokumen Permanen:</strong><ul><li>Akta pendirian dan perubahan organisasi</li><li>Surat keputusan penting (SK)</li><li><strong>Periode:</strong> Tidak ada batas waktu (selamanya)</li></ul><br><strong>2. Dokumen Jangka Panjang (10-30 tahun):</strong><ul><li>Surat perjanjian kerja</li><li>Audit reports</li></ul>',
                'category' => 'kebijakan'
            ],
            [
                'id' => 12,
                'question' => 'Apakah ada batasan ukuran file yang dapat diunggah?',
                'answer' => '<strong>Spesifikasi Upload Limits & Optimization Guide</strong><br><br><strong>📏 Batasan Ukuran File:</strong><br><br><strong>Per File Upload:</strong><ul><li><strong>Maksimal:</strong> 10 MB per dokumen</li><li><strong>Optimal:</strong> 2-5 MB untuk performa terbaik</li></ul><br><strong>📊 Quota Berdasarkan User Role:</strong><ul><li><strong>Super Admin:</strong> 25 MB per file, unlimited quota</li><li><strong>Staff:</strong> 10 MB per file, 200 MB daily</li></ul>',
                'category' => 'teknis'
            ]
        ];}}