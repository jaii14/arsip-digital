@extends('layouts.main')

@section('content')

<!-- Main Content -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light border-0 py-3">
            <h5 class="mb-0">
                <i class="fas fa-list-ul me-2"></i>
                Navigasi Panduan
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-nowrap gap-3 overflow-auto pb-2" style="scroll-behavior: smooth;">
                <!-- Surat Masuk -->
                <div class="nav-menu-item flex-shrink-0" data-category="surat" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#surat-masuk" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-primary bg-opacity-15">
                                    <i class="fas fa-inbox text-primary"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Masuk</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Surat Keluar -->
                <div class="nav-menu-item flex-shrink-0" data-category="surat" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#suratkeluar" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-success bg-opacity-15">
                                    <i class="fas fa-paper-plane text-success"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Keluar</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Payment -->
                <div class="nav-menu-item flex-shrink-0" data-category="keuangan" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="keuangan">
                        <a href="#payment" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-warning bg-opacity-15">
                                    <i class="fas fa-credit-card text-warning"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Payment</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Driver Direksi -->
                <div class="nav-menu-item flex-shrink-0" data-category="operasional" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="operasional">
                        <a href="#driver-direksi" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-info bg-opacity-15">
                                    <i class="fas fa-car text-info"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Driver Direksi</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- SPM -->
                <div class="nav-menu-item flex-shrink-0" data-category="administrasi" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="administrasi">
                        <a href="#spm" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-secondary bg-opacity-15">
                                    <i class="fas fa-file-invoice text-secondary"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">SPM</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- SMM/SKI/ORRR -->
                <div class="nav-menu-item flex-shrink-0" data-category="administrasi" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="administrasi">
                        <a href="#smm" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper" style="background-color: rgba(108, 117, 125, 0.15);">
                                    <i class="fas fa-clipboard-list" style="color: #6c757d;"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">SMM/SKI/ORRR</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- MOU -->
                <div class="nav-menu-item flex-shrink-0" data-category="legal" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="legal">
                        <a href="#mou" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-dark bg-opacity-15">
                                    <i class="fas fa-handshake text-dark"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">MOU</h6>
                                    <small class="text-muted">Memorandum of Understanding</small>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Surat Duka Cita -->
                <div class="nav-menu-item flex-shrink-0" data-category="surat" style="min-width: 160px;">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#surat-duka" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-danger bg-opacity-15">
                                    <i class="fas fa-heart text-danger"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Duka Cita</h6>
                                    <small class="text-muted">Surat belasungkawa</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light border-0 py-3">
            <h5 class="mb-0">
                <i class="fas fa-list-ul me-2"></i>
                Navigasi Panduan
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Surat Masuk -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#surat-masuk" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-primary bg-opacity-15">
                                    <i class="fas fa-inbox text-primary fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Masuk</h6>
                                    <small class="text-muted">Kelola surat masuk</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Surat Keluar -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#suratkeluar" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-success bg-opacity-15">
                                    <i class="fas fa-paper-plane text-success fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Keluar</h6>
                                    <small class="text-muted">Kelola surat keluar</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Payment -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="keuangan">
                        <a href="#payment" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-warning bg-opacity-15">
                                    <i class="fas fa-credit-card text-warning fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Payment</h6>
                                    <small class="text-muted">Sistem pembayaran</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Driver Direksi -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="operasional">
                        <a href="#driver-direksi" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-info bg-opacity-15">
                                    <i class="fas fa-car text-info fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Driver Direksi</h6>
                                    <small class="text-muted">Manajemen driver</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- SPM -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="administrasi">
                        <a href="#spm" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-secondary bg-opacity-15">
                                    <i class="fas fa-file-invoice text-secondary fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">SPM</h6>
                                    <small class="text-muted">Surat Perintah Membayar</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- SMM/SKI/ORRR -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="administrasi">
                        <a href="#smm" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper" style="background-color: rgba(108, 117, 125, 0.15);">
                                    <i class="fas fa-clipboard-list fa-lg" style="color: #6c757d;"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">SMM/SKI/ORRR</h6>
                                    <small class="text-muted">Dokumen administratif</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- MOU -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="legal">
                        <a href="#mou" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-dark bg-opacity-15">
                                    <i class="fas fa-handshake text-dark fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">MOU</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Surat Duka Cita -->
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="nav-menu-item" data-category="surat">
                        <a href="#surat-duka" class="text-decoration-none">
                            <div class="menu-card h-100">
                                <div class="menu-icon-wrapper bg-danger bg-opacity-15">
                                    <i class="fas fa-heart text-danger fa-lg"></i>
                                </div>
                                <div class="menu-content">
                                    <h6 class="mb-1 text-dark">Surat Duka Cita</h6>
                                    <small class="text-muted">Surat belasungkawa</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- Content Area -->
        <div class="col-lg-9">
            <div class="row g-4" id="guideContent">
                
                <!-- Surat Masuk -->
                <div class="col-12 guide-item" id="surat-masuk" data-category="surat">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-white border-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-inbox me-3 fa-lg"></i>
                                    <h4 class="mb-0">Panduan Surat Masuk</h4>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-print me-2"></i>Print Panduan</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-download me-2"></i>Download PDF</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-video me-2"></i>Video Tutorial</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info border-0 mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-info-circle me-3 mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Informasi Penting</h6>
                                        <p class="mb-0">Fitur ini digunakan untuk mencatat dan mengelola semua surat yang masuk ke organisasi.</p>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mb-3">
                                <i class="fas fa-list-ol me-2 text-primary"></i>
                                Langkah-langkah Penggunaan
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">1</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Login ke Sistem</h6>
                                            <p class="text-muted mb-0">Masuk menggunakan username dan password yang telah terdaftar</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">2</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Pilih Menu Surat Masuk</h6>
                                            <p class="text-muted mb-0">Klik menu "Surat Masuk" di sidebar navigasi</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">3</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Tambah Surat Baru</h6>
                                            <p class="text-muted mb-0">Klik tombol "Tambah Surat Masuk" untuk menambah data baru</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">4</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Isi Form Data</h6>
                                            <p class="text-muted mb-0">Lengkapi semua field yang diperlukan seperti nomor surat, tanggal, pengirim, dan perihal</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-primary rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">5</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Upload File</h6>
                                            <p class="text-muted mb-0">Upload file surat dalam format PDF atau gambar (opsional)</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <span class="badge bg-success rounded-circle" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">6</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Simpan Data</h6>
                                            <p class="text-muted mb-0">Klik tombol "Simpan" untuk menyimpan data surat masuk</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <div class="alert alert-warning border-0">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Tips & Catatan Penting
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Pastikan nomor surat tidak duplikat dengan data yang sudah ada</li>
                                        <li>Format tanggal surat harus sesuai dengan format yang ditentukan sistem</li>
                                        <li>File yang diupload maksimal berukuran 5MB</li>
                                        <li>Data yang sudah disimpan dapat diedit atau dihapus jika diperlukan</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="mt-4 text-center">
                                <button class="btn btn-primary me-2">
                                    <i class="fas fa-play me-2"></i>Video Tutorial
                                </button>
                                <button class="btn btn-outline-primary">
                                    <i class="fas fa-download me-2"></i>Download Panduan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Surat Keluar -->
                <div class="col-12 guide-item" id="suratkeluar" data-category="surat">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-success text-white border-0">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-paper-plane me-3 fa-lg"></i>
                                    <h4 class="mb-0">Panduan Surat Keluar</h4>
                                </div>
                                <span class="badge bg-light text-dark">Operasional</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">Fitur untuk mengelola dan mencatat semua surat yang keluar dari organisasi.</p>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-3">Proses Surat Keluar:</h6>
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <h6>Buat Draft Surat</h6>
                                                <p class="text-muted">Siapkan konsep surat yang akan dikirim</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-warning"></div>
                                            <div class="timeline-content">
                                                <h6>Review & Approval</h6>
                                                <p class="text-muted">Surat direview dan disetujui oleh pihak berwenang</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-info"></div>
                                            <div class="timeline-content">
                                                <h6>Input ke Sistem</h6>
                                                <p class="text-muted">Data surat diinput ke dalam sistem</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <h6>Pengiriman</h6>
                                                <p class="text-muted">Surat dikirim ke tujuan yang ditentukan</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light rounded p-3">
                                        <h6 class="mb-3">Field Wajib:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check-circle text-success me-2"></i>Nomor Surat</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i>Tanggal Surat</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i>Tujuan/Penerima</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i>Perihal</li>
                                            <li><i class="fas fa-check-circle text-success me-2"></i>Penandatangan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="col-12 guide-item" id="payment" data-category="keuangan">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-warning text-white border-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-credit-card me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan Payment System</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card bg-light border-0">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <i class="fas fa-money-bill-wave text-success me-2"></i>
                                                Pembayaran Masuk
                                            </h5>
                                            <p class="card-text">Kelola semua transaksi pembayaran yang masuk ke organisasi.</p>
                                            <ul class="list-unstyled">
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Input data pembayaran</li>
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Verifikasi pembayaran</li>
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Generate receipt</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light border-0">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <i class="fas fa-credit-card text-danger me-2"></i>
                                                Pembayaran Keluar
                                            </h5>
                                            <p class="card-text">Kelola semua transaksi pembayaran yang keluar dari organisasi.</p>
                                            <ul class="list-unstyled">
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Buat permintaan pembayaran</li>
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Approval workflow</li>
                                                <li><i class="fas fa-arrow-right text-primary me-2"></i>Eksekusi pembayaran</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h5 class="mb-3">Metode Pembayaran yang Didukung:</h5>
                                <div class="row g-3">
                                    <div class="col-md-3 col-sm-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-university fa-2x text-primary mb-2"></i>
                                            <h6>Transfer Bank</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-money-bill fa-2x text-success mb-2"></i>
                                            <h6>Tunai</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-credit-card fa-2x text-info mb-2"></i>
                                            <h6>Kartu Kredit</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="text-center p-3 border rounded">
                                            <i class="fas fa-mobile-alt fa-2x text-warning mb-2"></i>
                                            <h6>E-Wallet</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Driver Direksi -->
                <div class="col-12 guide-item" id="driver-direksi" data-category="operasional">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-info text-white border-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-car me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan Driver Direksi</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info border-0 mb-4">
                                <h6 class="alert-heading">Sistem Manajemen Driver</h6>
                                <p class="mb-0">Fitur ini digunakan untuk mengelola jadwal, penggunaan kendaraan, dan aktivitas driver direksi.</p>
                            </div>

                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-calendar me-2"></i>Jadwal Driver</h6>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-unstyled mb-0">
                                                <li><i class="fas fa-check text-success me-2"></i>Buat jadwal harian</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Atur waktu pickup</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Tentukan rute perjalanan</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Konfirmasi ketersediaan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fas fa-car-side me-2"></i>Manajemen Kendaraan</h6>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-unstyled mb-0">
                                                <li><i class="fas fa-check text-success me-2"></i>Daftar kendaraan tersedia</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Status kendaraan</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Maintenance schedule</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Fuel monitoring</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning text-white">
                                            <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Laporan Aktivitas</h6>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-unstyled mb-0">
                                                <li><i class="fas fa-check text-success me-2"></i>Log perjalanan</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Jam kerja driver</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Konsumsi bahan bakar</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Evaluasi kinerja</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SPM -->
                <div class="col-12 guide-item" id="spm" data-category="administrasi">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-secondary text-white border-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-invoice me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan SPM (Surat Perintah Membayar)</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="mb-3">Alur Proses SPM:</h5>
                                    <div class="process-flow">
                                        <div class="process-step">
                                            <div class="step-number">1</div>
                                            <div class="step-content">
                                                <h6>Pengajuan SPM</h6>
                                                <p class="text-muted">Unit kerja mengajukan SPM dengan melengkapi dokumen pendukung</p>
                                            </div>
                                        </div>
                                        <div class="process-arrow">
                                            <i class="fas fa-arrow-down text-muted"></i>
                                        </div>
                                        <div class="process-step">
                                            <div class="step-number">2</div>
                                            <div class="step-content">
                                                <h6>Verifikasi Dokumen</h6>
                                                <p class="text-muted">Tim keuangan melakukan verifikasi kelengkapan dan kebenaran dokumen</p>
                                            </div>
                                        </div>
                                        <div class="process-arrow">
                                            <i class="fas fa-arrow-down text-muted"></i>
                                        </div>
                                        <div class="process-step">
                                            <div class="step-number">3</div>
                                            <div class="step-content">
                                                <h6>Persetujuan</h6>
                                                <p class="text-muted">SPM disetujui oleh pejabat yang berwenang</p>
                                            </div>
                                        </div>
                                        <div class="process-arrow">
                                            <i class="fas fa-arrow-down text-muted"></i>
                                        </div>
                                        <div class="process-step">
                                            <div class="step-number">4</div>
                                            <div class="step-content">
                                                <h6>Eksekusi Pembayaran</h6>
                                                <p class="text-muted">Pembayaran dilaksanakan sesuai dengan SPM yang telah disetujui</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light border-0">
                                        <div class="card-body">
                                            <h6 class="mb-3">Dokumen Pendukung:</h6>
                                            <ul class="list-unstyled">
                                                <li><i class="fas fa-file-alt text-primary me-2"></i>Surat Permintaan</li>
                                                <li><i class="fas fa-file-alt text-primary me-2"></i>RAB/Anggaran</li>
                                                <li><i class="fas fa-file-alt text-primary me-2"></i>Invoice/Kwitansi</li>
                                                <li><i class="fas fa-file-alt text-primary me-2"></i>Bukti Setor Pajak</li>
                                                <li><i class="fas fa-file-alt text-primary me-2"></i>Kontrak/SPK</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SMM/SKI/ORRR -->
                <div class="col-12 guide-item" id="smm" data-category="administrasi">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header text-white border-0" style="background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clipboard-list me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan SMM/SKI/ORRR</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="fas fa-file-contract fa-2x text-primary"></i>
                                        </div>
                                        <h5 class="mt-3 mb-2">SMM</h5>
                                        <p class="text-muted">Surat Mandat Membayar untuk otorisasi pembayaran rutin</p>
                                        <div class="d-grid">
                                            <button class="btn btn-outline-primary btn-sm">Detail Panduan</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="fas fa-file-signature fa-2x text-success"></i>
                                        </div>
                                        <h5 class="mt-3 mb-2">SKI</h5>
                                        <p class="text-muted">Surat Keterangan Impor untuk proses administrasi impor</p>
                                        <div class="d-grid">
                                            <button class="btn btn-outline-success btn-sm">Detail Panduan</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="fas fa-file-medical fa-2x text-warning"></i>
                                        </div>
                                        <h5 class="mt-3 mb-2">ORRR</h5>
                                        <p class="text-muted">Operational Risk Report and Review untuk manajemen risiko</p>
                                        <div class="d-grid">
                                            <button class="btn btn-outline-warning btn-sm">Detail Panduan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <div class="alert alert-light border">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-lightbulb text-warning me-2"></i>
                                        Tips Penggunaan
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="mb-0">
                                                <li>Pastikan semua field wajib telah diisi</li>
                                                <li>Upload dokumen dalam format yang benar</li>
                                                <li>Periksa kembali data sebelum submit</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="mb-0">
                                                <li>Simpan draft jika belum selesai</li>
                                                <li>Gunakan fitur preview sebelum finalisasi</li>
                                                <li>Pantau status approval secara berkala</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MOU -->
                <div class="col-12 guide-item" id="mou" data-category="legal">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-dark text-white border-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-handshake me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan MOU (Memorandum of Understanding)</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info border-0 mb-4">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle me-3 mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Tentang MOU</h6>
                                        <p class="mb-0">MOU adalah dokumen legal yang mencatat kesepahaman antara dua atau lebih pihak untuk bekerja sama dalam hal tertentu.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h5 class="mb-3">
                                        <i class="fas fa-tasks text-primary me-2"></i>
                                        Tahapan Pembuatan MOU
                                    </h5>
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-start">
                                                <span class="badge bg-primary rounded-pill me-3">1</span>
                                                <div>
                                                    <h6 class="mb-1">Identifikasi Kebutuhan</h6>
                                                    <p class="text-muted mb-0">Tentukan tujuan dan ruang lingkup kerja sama</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-start">
                                                <span class="badge bg-primary rounded-pill me-3">2</span>
                                                <div>
                                                    <h6 class="mb-1">Negosiasi & Diskusi</h6>
                                                    <p class="text-muted mb-0">Lakukan negosiasi dengan pihak terkait</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-start">
                                                <span class="badge bg-primary rounded-pill me-3">3</span>
                                                <div>
                                                    <h6 class="mb-1">Penyusunan Draft</h6>
                                                    <p class="text-muted mb-0">Buat draft MOU sesuai kesepakatan</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-start">
                                                <span class="badge bg-success rounded-pill me-3">4</span>
                                                <div>
                                                    <h6 class="mb-1">Penandatanganan</h6>
                                                    <p class="text-muted mb-0">Tanda tangan oleh pihak berwenang</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-3">
                                        <i class="fas fa-file-alt text-success me-2"></i>
                                        Komponen MOU
                                    </h5>
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Pembukaan:</strong> Identitas para pihak
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Latar Belakang:</strong> Dasar kerja sama
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Tujuan:</strong> Sasaran yang ingin dicapai
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Ruang Lingkup:</strong> Batasan kerja sama
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Hak & Kewajiban:</strong> Tanggung jawab masing-masing
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Jangka Waktu:</strong> Masa berlaku MOU
                                                </li>
                                                <li>
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <strong>Penutup:</strong> Ketentuan lain dan tanda tangan
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Surat Duka Cita -->
                <div class="col-12 guide-item" id="surat-duka" data-category="surat">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-danger text-white border-0">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-heart me-3 fa-lg"></i>
                                <h4 class="mb-0">Panduan Surat Duka Cita</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-light border-danger">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-heart text-danger me-3 mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading text-danger mb-2">Surat Belasungkawa</h6>
                                        <p class="mb-0">Fitur ini digunakan untuk membuat dan mengirim surat belasungkawa kepada keluarga yang berduka cita.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-8">
                                    <h5 class="mb-3">Langkah-langkah Membuat Surat Duka Cita:</h5>
                                    
                                    <div class="accordion" id="dukaAccordion">
                                        <div class="accordion-item border">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#step1" aria-expanded="true">
                                                    <i class="fas fa-user-plus text-primary me-2"></i>
                                                    Step 1: Input Data Penerima
                                                </button>
                                            </h2>
                                            <div id="step1" class="accordion-collapse collapse show" data-bs-parent="#dukaAccordion">
                                                <div class="accordion-body">
                                                    <ul class="list-unstyled">
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Nama lengkap penerima surat</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Alamat lengkap</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Hubungan dengan almarhum/almarhumah</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Nomor kontak (opsional)</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="accordion-item border">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step2">
                                                    <i class="fas fa-edit text-success me-2"></i>
                                                    Step 2: Tulis Isi Surat
                                                </button>
                                            </h2>
                                            <div id="step2" class="accordion-collapse collapse" data-bs-parent="#dukaAccordion">
                                                <div class="accordion-body">
                                                    <ul class="list-unstyled">
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Pilih template yang tersedia</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Sesuaikan dengan kondisi</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Tambahkan pesan personal jika diperlukan</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Review dan koreksi teks</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="accordion-item border">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step3">
                                                    <i class="fas fa-paper-plane text-info me-2"></i>
                                                    Step 3: Kirim Surat
                                                </button>
                                            </h2>
                                            <div id="step3" class="accordion-collapse collapse" data-bs-parent="#dukaAccordion">
                                                <div class="accordion-body">
                                                    <ul class="list-unstyled">
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Preview surat sebelum dikirim</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Pilih metode pengiriman (pos/email)</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Tentukan tanggal pengiriman</li>
                                                        <li><i class="fas fa-arrow-right text-muted me-2"></i>Konfirmasi pengiriman</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="card bg-light border-0">
                                        <div class="card-header bg-transparent">
                                            <h6 class="mb-0">
                                                <i class="fas fa-file-alt text-danger me-2"></i>
                                                Template Tersedia
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="list-group list-group-flush">
                                                <div class="list-group-item bg-transparent border-0 px-0 py-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file text-primary me-2"></i>
                                                        <span>Template Formal</span>
                                                    </div>
                                                </div>
                                                <div class="list-group-item bg-transparent border-0 px-0 py-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file text-success me-2"></i>
                                                        <span>Template Personal</span>
                                                    </div>
                                                </div>
                                                <div class="list-group-item bg-transparent border-0 px-0 py-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file text-info me-2"></i>
                                                        <span>Template Organisasi</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <div class="alert alert-warning border-0 py-2">
                                            <small>
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                <strong>Perhatian:</strong> Pastikan data almarhum/almarhumah sudah benar sebelum mengirim surat.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body text-center py-4">
                    <h5 class="mb-3">
                        <i class="fas fa-rocket text-primary me-2"></i>
                        Butuh Bantuan Lebih Lanjut?
                    </h5>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="#" class="btn btn-primary">
                            <i class="fas fa-headset me-2"></i>Hubungi Support
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-video me-2"></i>Video Tutorial
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-question-circle me-2"></i>FAQ
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-download me-2"></i>Download Manual
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.text-purple {
    color: #6f42c1;
}

.bg-purple {
    background-color: #6f42c1;
}

.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1.5rem;
    position: relative;
}

.timeline-marker {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 1rem;
    margin-top: 0.25rem;
    flex-shrink: 0;
}

.timeline-content {
    flex: 1;
}

.timeline-content h6 {
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.process-flow {
    position: relative;
}

.process-step {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1.5rem;
}

.step-number {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 1rem;
    flex-shrink: 0;
}

.step-content h6 {
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.process-arrow {
    text-align: center;
    margin: -0.5rem 0;
}

.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.list-group-item {
    transition: background-color 0.2s ease-in-out;
}

.list-group-item:hover {
    background-color: rgba(0,0,0,0.02);
}

.guide-item {
    scroll-margin-top: 2rem;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .lead {
        font-size: 1rem;
    }
    
    .process-step, .timeline-item {
        flex-direction: column;
        text-align: center;
    }
    
    .step-number, .timeline-marker {
        margin: 0 auto 0.5rem auto;
    }
}
</style>

<script>
function searchGuides() {
    const searchTerm = document.getElementById('searchGuide').value.toLowerCase();
    const guideItems = document.querySelectorAll('.guide-item');
    
    guideItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Smooth scroll for navigation
document.querySelectorAll('#guideNavigation a').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            
            // Update active navigation
            document.querySelectorAll('#guideNavigation a').forEach(nav => {
                nav.classList.remove('active');
            });
            this.classList.add('active');
        }
    });
});

// Highlight navigation on scroll
window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('.guide-item');
    const navLinks = document.querySelectorAll('#guideNavigation a');
    
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 100;
        const sectionHeight = section.clientHeight;
        
        if (window.pageYOffset >= sectionTop && window.pageYOffset < sectionTop + sectionHeight) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) {
            link.classList.add('active');
        }
    });
});

// Initialize tooltips if using Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    // Add some animation delays for cards
    const cards = document.querySelectorAll('.guide-item .card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate__animated', 'animate__fadeInUp');
    });
    
    // Add click handlers for action buttons
    document.querySelectorAll('.btn').forEach(button => {
        if (button.textContent.includes('Video Tutorial')) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Video tutorial akan segera tersedia!');
            });
        }
        
        if (button.textContent.includes('Download')) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Fitur download akan segera tersedia!');
            });
        }
    });
});

// Filter guides by category
function filterByCategory(category) {
    const guideItems = document.querySelectorAll('.guide-item');
    
    guideItems.forEach(item => {
        if (category === 'all' || item.getAttribute('data-category') === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Add category filter buttons functionality
document.addEventListener('DOMContentLoaded', function() {
    // Create category filter buttons
    const categories = [
        { key: 'all', label: 'Semua', icon: 'fas fa-th-large' },
        { key: 'surat', label: 'Surat Menyurat', icon: 'fas fa-envelope' },
        { key: 'keuangan', label: 'Keuangan', icon: 'fas fa-money-bill-wave' },
        { key: 'operasional', label: 'Operasional', icon: 'fas fa-cogs' },
        { key: 'administrasi', label: 'Administrasi', icon: 'fas fa-file-alt' },
        { key: 'legal', label: 'Legal', icon: 'fas fa-gavel' }
    ];
    
    // You can add category filter buttons to the UI if needed
    console.log('Panduan website berhasil dimuat dengan', document.querySelectorAll('.guide-item').length, 'panduan');
});
</script>

@endsection