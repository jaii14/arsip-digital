@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">Data Mutasi</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <!-- Import / Export / Tambah / Hapus -->
            <form action="{{ route('mutasi.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-2">
                @csrf
                <div>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Import
                    </button>
                    <a href="{{ route('mutasi.export') }}" class="btn btn-outline-success">
                        Export
                    </a>
                    <a href="{{ route('mutasi.create') }}" class="btn btn-primary">
                        Tambah Data Baru
                    </a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">
                        Hapus Terpilih
                    </button>
                </div>
            </form>

            <!-- Search -->
            <form method="GET" action="{{ route('mutasi.index') }}" class="mt-3 d-flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nama, NIK, nomor surat...">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>
                <a href="{{ route('mutasi.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </form>
        </div>

        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('mutasi.bulkDelete') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="50">
                                    <div class="form-check">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </div>
                                </th>
                                <th class="text-center">No Arsip</th>
                                <th class="text-center">No Surat</th>
                                <th class="text-center">Tanggal Surat</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">NIK</th>
                                <th class="text-center">Jabatan</th>
                                <th class="text-center">Level</th>
                                <th class="text-center">Unit Lama</th>
                                <th class="text-center">Unit Baru</th>
                                <th class="text-center">TMT</th>
                                <th class="text-center">Dokumen</th>
                                <th class="text-center">PIC</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($mutasis as $mutasi)
                            <tr>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="checkbox" name="ids[]" value="{{ $mutasi->id }}" class="form-check-input">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $mutasi->nomor_arsip }}</span>
                                </td>
                                <td class="text-center">{{ $mutasi->nomor_surat }}</td>
                                <td class="text-center">
                                    {{ $mutasi->tanggal_surat ? \Carbon\Carbon::parse($mutasi->tanggal_surat)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="text-center">{{ $mutasi->nama }}</td>
                                <td class="text-center">{{ $mutasi->nik }}</td>
                                <td class="text-center">{{ $mutasi->jabatan }}</td>
                                <td class="text-center">{{ $mutasi->level }}</td>
                                <td class="text-center">{{ $mutasi->unit_kerja_lama }}</td>
                                <td class="text-center">{{ $mutasi->unit_kerja_baru }}</td>
                                <td class="text-center">
                                    {{ $mutasi->tmt ? \Carbon\Carbon::parse($mutasi->tmt)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="text-center">
                                    @if($mutasi->dokumen)
                                        <a href="{{ $mutasi->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">
                                            Lihat Dokumen
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $mutasi->pic }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('mutasi.edit', $mutasi->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ route('mutasi.destroy', $mutasi->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="15" class="text-center py-5">
                                    <div class="text-muted">
                                        <h5>Tidak ada data</h5>
                                        <p class="mb-0">Belum ada data mutasi yang tersimpan</p>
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

<script>
document.getElementById('select-all').addEventListener('click', function(event) {
    const checked = event.target.checked;
    document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});
</script>

<style>
.card {
    border-radius: 10px;
}
.btn {
    border-radius: 6px;
}
.table th, .table td {
    padding: 10px;
    vertical-align: middle;
    font-size: 0.875rem; /* 14px → 2 angka lebih kecil dari default */
}
.badge {
    font-size: 0.75rem; /* lebih kecil supaya seimbang */
}
</style>

@endsection
