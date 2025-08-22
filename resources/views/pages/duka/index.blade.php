@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">Data Duka</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('duka.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-2">
                @csrf
                <div>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Import
                    </button>
                    <a href="{{ route('duka.export') }}" class="btn btn-outline-success">
                        Export
                    </a>
                    <a href="{{ route('duka.create') }}" class="btn btn-primary">
                        Tambah Data Baru
                    </a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">
                        Hapus Terpilih
                    </button>
                </div>
            </form>
            <form method="GET" action="{{ route('duka.index') }}" class="mt-3 d-flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nomor arsip, nomor surat, atau uraian...">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>
                <a href="{{ route('duka.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </form>
        </div>
        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('duka.bulkDelete') }}" method="POST">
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
        <th class="text-center" width="20" style="border:1px solid #dee2e6;">Nomor Arsip</th>
        <th class="text-center" width="150" style="border:1px solid #dee2e6;">Nomor Surat</th>
        <th class="text-center" width="120" style="border:1px solid #dee2e6;">Tanggal</th>
        <th style="border:1px solid #dee2e6;">Uraian</th>
        <th class="text-center" width="150" style="border:1px solid #dee2e6;">Dokumen</th>
        <th class="text-center" width="150" style="border:1px solid #dee2e6;">Aksi</th>
    </tr>
</thead>

                                <tbody>
            @forelse($dukas as $duka)
            <tr>
                <td class="text-center">
                    <div class="form-check">
                        <input type="checkbox" name="ids[]" value="{{ $duka->id }}" class="form-check-input">
                    </div>
                </td>
                <td class="text-center">
                    <span class="badge bg-primary">{{ $duka->nomor_arsip }}</span>
                </td>
                <td class="text-center">
                    {{ $duka->nomor_surat }}
                </td>
                <td class="text-center">
                    {{ \Carbon\Carbon::parse($duka->tanggal_surat)->format('d-m-Y') }}
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 400px;" title="{{ $duka->uraian }}">
                        {{ $duka->uraian }}
                    </div>
                </td>
                <td class="text-center">
                    @if($duka->dokumen)
                        <a href="{{ $duka->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">
                            Lihat Dokumen
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('duka.edit', $duka->id) }}" class="btn btn-warning">
                            Edit
                        </a>
                        <form action="{{ route('duka.destroy', $duka->id) }}" method="POST" class="d-inline">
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
                <td colspan="7" class="text-center py-5">
                    <div class="text-muted">
                        <h5>Tidak ada data</h5>
                        <p class="mb-0">Belum ada data duka yang tersimpan</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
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
