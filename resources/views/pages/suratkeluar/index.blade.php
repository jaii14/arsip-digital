@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">Data Surat Keluar</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('suratkeluar.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-2">
                @csrf
                <div>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Import</button>
                    <a href="{{ route('suratkeluar.export') }}" class="btn btn-outline-success">Export</a>
                    <a href="{{ route('suratkeluar.create') }}" class="btn btn-primary">Tambah Data Baru</a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">
                        Hapus Terpilih
                    </button>
                </div>
            </form>
            <form method="GET" action="{{ route('suratkeluar.index') }}" class="mt-3 d-flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nomor arsip, nomor surat, perihal, dari, atau tujuan...">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('suratkeluar.index') }}" class="btn btn-outline-secondary">Reset</a>
            </form>
        </div>

        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('suratkeluar.bulkDelete') }}" method="POST">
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
                                <th class="text-center" width="20">Nomor Arsip</th>
                                <th class="text-center" width="150">Nomor Surat</th>
                                <th class="text-center" width="120">Tanggal Surat</th>
                                <th>Perihal</th>
                                <th>Dari</th>
                                <th>Tujuan</th>
                                <th class="text-center">Dokumen</th>
                                <th>Klasifikasi</th>
                                <th>PIC</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($suratkeluars as $sk)
                            <tr>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="checkbox" name="ids[]" value="{{ $sk->id }}" class="form-check-input">
                                    </div>
                                </td>
                                <td class="text-center"><span class="badge bg-primary">{{ $sk->nomor_arsip }}</span></td>
                                <td class="text-center">{{ $sk->nomor_surat }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($sk->tanggal_surat)->format('d-m-Y') }}</td>
                                <td>{{ $sk->perihal }}</td>
                                <td>{{ $sk->dari }}</td>
                                <td>{{ $sk->tujuan }}</td>
                                <td class="text-center">
                                    @if($sk->dokumen)
                                        <a href="{{ $sk->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat Dokumen</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $sk->klasifikasi }}</td>
                                <td>{{ $sk->pic }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('suratkeluar.edit', $sk->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('suratkeluar.destroy', $sk->id) }}" method="POST" class="d-inline">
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
                                        <p class="mb-0">Belum ada data surat keluar yang tersimpan</p>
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
.card { border-radius: 10px; }
.btn { border-radius: 6px; }
.table th, .table td { padding: 12px; vertical-align: middle; }
.badge { font-size: 0.85em; }
</style>
@endsection
