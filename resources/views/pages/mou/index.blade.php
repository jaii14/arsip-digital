@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">📑 Data MOU & Dokumen Lainnya</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('mou.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-2">
                @csrf
                <div>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Import</button>
                    <a href="{{ route('mou.export') }}" class="btn btn-outline-success">Export</a>
                    <a href="{{ route('mou.create') }}" class="btn btn-primary">Tambah Data Baru</a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">Hapus Terpilih</button>
                </div>
            </form>
            <form method="GET" action="{{ route('mou.index') }}" class="mt-3 d-flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nomor arsip, nama dokumen, jenis, atau PIC...">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('mou.index') }}" class="btn btn-outline-secondary">Reset</a>
            </form>
        </div>
        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('mou.bulkDelete') }}" method="POST">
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
                                <th class="text-center" width="70" style="border:1px solid #dee2e6;">Nomor Arsip</th>
                                <th class="text-center" width="120" style="border:1px solid #dee2e6;">Tanggal Dokumen</th>
                                <th style="border:1px solid #dee2e6;">Nama Dokumen</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Jenis</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Dokumen</th>
                                <th class="text-center" width="120" style="border:1px solid #dee2e6;">PIC</th>
                                <th class="text-center" width="150" style="border:1px solid #dee2e6;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mous as $mou)
                            <tr>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="checkbox" name="ids[]" value="{{ $mou->id }}" class="form-check-input">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $mou->nomor_arsip }}</span>
                                </td>
                                <td class="text-center">
                                    {{ $mou->tanggal_dokumen ? \Carbon\Carbon::parse($mou->tanggal_dokumen)->format('d-m-Y') : '-' }}
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;" title="{{ $mou->nama_dokumen }}">
                                        {{ $mou->nama_dokumen }}
                                    </div>
                                </td>
                                <td class="text-center">{{ $mou->jenis ?? '-' }}</td>
                                <td class="text-center">
                                    @if($mou->dokumen)
                                        <a href="{{ $mou->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $mou->pic ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('mou.edit', $mou->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('mou.destroy', $mou->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <h5>Tidak ada data</h5>
                                        <p class="mb-0">Belum ada data MOU yang tersimpan</p>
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
    padding: 12px;
    vertical-align: middle;
}
.badge {
    font-size: 0.85em;
}
</style>
@endsection
