@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">📩 Data Surat Masuk</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('suratmasuk.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-2">
                @csrf
                <div>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Import</button>
                    <a href="{{ route('suratmasuk.export') }}" class="btn btn-outline-success">Export</a>
                    <a href="{{ route('suratmasuk.create') }}" class="btn btn-primary">Tambah Data Baru</a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">
                        Hapus Terpilih
                    </button>
                </div>
            </form>

            <!-- Search -->
            <form method="GET" action="{{ route('suratmasuk.index') }}" class="mt-3 d-flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nomor arsip, nomor surat, perihal, dari atau tujuan...">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('suratmasuk.index') }}" class="btn btn-outline-secondary">Reset</a>
            </form>
        </div>

        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('suratmasuk.bulkDelete') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="50" style="border:1px solid #dee2e6;">
                                    <div class="form-check">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </div>
                                </th>
                                <th class="text-center" width="80" style="border:1px solid #dee2e6;">Nomor Arsip</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Nomor Surat</th>
                                <th class="text-center" width="120" style="border:1px solid #dee2e6;">Tanggal</th>
                                <th style="border:1px solid #dee2e6;">Perihal</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Dari</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Tujuan</th>
                                <th class="text-center" width="120" style="border:1px solid #dee2e6;">Klasifikasi</th>
                                <th class="text-center" width="120" style="border:1px solid #dee2e6;">PIC</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Dokumen</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suratmasuks as $suratmasuk)
                            <tr>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="checkbox" name="ids[]" value="{{ $suratmasuk->id }}" class="form-check-input">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $suratmasuk->nomor_arsip }}</span>
                                </td>
                                <td class="text-center">{{ $suratmasuk->nomor_surat }}</td>
                                <td class="text-center">
                                    @if($suratmasuk->tanggal_surat)
                                        {{ \Carbon\Carbon::parse($suratmasuk->tanggal_surat)->format('d-m-Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;" title="{{ $suratmasuk->perihal }}">
                                        {{ $suratmasuk->perihal }}
                                    </div>
                                </td>
                                <td class="text-center">{{ $suratmasuk->dari }}</td>
                                <td class="text-center">{{ $suratmasuk->tujuan }}</td>
                                <td class="text-center">{{ $suratmasuk->klasifikasi }}</td>
                                <td class="text-center">{{ $suratmasuk->pic }}</td>
                                <td class="text-center">
                                    @if($suratmasuk->dokumen)
                                        <a href="{{ $suratmasuk->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat Dokumen</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('suratmasuk.edit', $suratmasuk->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('suratmasuk.destroy', $suratmasuk->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <div class="text-muted">
                                        <h5>Tidak ada data</h5>
                                        <p class="mb-0">Belum ada data surat masuk yang tersimpan</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

z

<style>
.card {
    border-radius: 10px;
}
.btn {
    border-radius: 6px;
}
.table th, .table td {
    padding: 12px;
    vertical-align: middle;
}
    table td:nth-child(3), 
    table th:nth-child(3) {
        white-space: normal !important;
        word-wrap: break-word;
        word-break: break-word;
        max-width: 200px; /* boleh disesuaikan */
            padding: 12px;
    vertical-align: middle;
    }
.badge {
    font-size: 0.85em;
}
</style>
@endsection
