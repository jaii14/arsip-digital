@extends('layouts.main')


@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">Data Driver Direksi</h1>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('driverdireksi.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill">Import</button>
                    <a href="{{ route('driverdireksi.export') }}" class="btn btn-outline-success flex-fill">Export</a>
                    <a href="{{ route('driverdireksi.create') }}" class="btn btn-primary">Tambah Data Baru</a>
                    <button type="submit" form="bulk-delete-form" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data terpilih?')">Hapus Terpilih</button>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <form id="bulk-delete-form" action="{{ route('driverdireksi.bulkDelete') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="0">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th>No Arsip</th>
                                <th>Tanggal Pembuatan</th>
                                <th>Jenis Dokumen</th>
                                <th>No Referensi PD SAP</th>
                                <th style="min-width:100px;">Nilai</th>
                                <th>Keterangan Pembayaran</th>
                                <th class="text-center">Dokumen</th>
                                <th>Disetujui</th>
                                <th>Pencairan</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($driverdireksis as $item)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="form-check-input">
                                </td>
                                <td>{{ $item->no_arsip }}</td>
                                <td>
                                    @if($item->tanggal_pembuatan)
                                        {{ \Carbon\Carbon::parse($item->tanggal_pembuatan)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->jenis_dokumen }}</td>
                                <td>{{ $item->no_referensi_pd_sap }}</td>
                                <td>
                                    @if(!is_null($item->nilai))
                                        Rp {{ number_format($item->nilai, 0, ',', '.') }}
                                    @else
                                        Rp 0
                                    @endif
                                </td>
                                <td>{{ $item->keterangan_pembayaran }}</td>
                                <td class="text-center">
                                    @if($item->dokumen)
                                        <a href="{{ $item->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $item->disetujui }}</td>
                                <td>{{ $item->pencairan }}</td>
                                <td>{{ $item->ket }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('driverdireksi.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                                        <form action="{{ route('driverdireksi.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                                
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" class="text-center py-5 text-muted">
                                    Tidak ada data
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3 me-3">
    {{ $driverdireksis->links('pagination::simple-default') }}
</div>
            </form>
        </div>
    </div>
</div>

<style>
/* Memperkecil panah pagination */
.pagination svg {
    width: 1em;
    height: 1em;
}
.pagination span, .pagination a {
    font-size: 0.8rem; /* sesuaikan teks */
}
</style>

<script>
document.getElementById('select-all').addEventListener('click', function(event) {
    const checked = event.target.checked;
    document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});
</script>
@endsection
