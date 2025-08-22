@extends('layouts.main')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-primary mb-0">
            Data {{ strtoupper($jenis) }}
        </h1>
    </div>

    <!-- Jenis Selection -->
    <div class="mb-3">
        <form method="GET" action="{{ route('smm_ski_orr.index') }}" class="d-flex gap-2 align-items-center">
            <select name="jenis" class="form-select" onchange="this.form.submit()">
                <option value="smm" {{ $jenis === 'smm' ? 'selected' : '' }}>SMM</option>
                <option value="ski" {{ $jenis === 'ski' ? 'selected' : '' }}>SKI</option>
                <option value="orr" {{ $jenis === 'orr' ? 'selected' : '' }}>ORR</option>
            </select>
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari...">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <!-- Data Table -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <form action="{{ route('smm_ski_orr.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-column flex-md-row">
                @csrf
                <input type="hidden" name="jenis" value="{{ $jenis }}">
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Import</button>
                    <a href="{{ route('smm_ski_orr.export', ['jenis'=>$jenis]) }}" class="btn btn-outline-success">Export</a>
                    <a href="{{ route('smm_ski_orr.create', ['jenis'=>$jenis]) }}" class="btn btn-primary">Tambah Data Baru</a>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="50">#</th>
                            @if($jenis==='smm')
                                <th class="text-center">Nomor Arsip</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Tahun</th>
                                <th>Judul Dokumen</th>
                                <th>Dokumen</th>
                                <th>PIC</th>
                            @elseif($jenis==='ski')
                                <th class="text-center">Nomor Arsip</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Tahun</th>
                                <th>Dokumen</th>
                                <th>PIC</th>
                            @else
                                <th class="text-center">Nomor Arsip</th>
                                <th>Divisi</th>
                                <th>Tahun</th>
                                <th>Periode</th>
                                <th>Dokumen</th>
                                <th>PIC</th>
                            @endif
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            @if($jenis==='smm')
                                <td class="text-center">{{ $item->nomor_arsip }}</td>
                                <td class="text-center">{{ $item->kode }}</td>
                                <td class="text-center">{{ $item->tahun }}</td>
                                <td>{{ $item->judul_dokumen }}</td>
                                <td>
                                    @if($item->dokumen)
                                        <a href="{{ $item->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat</a>
                                    @endif
                                </td>
                                <td>{{ $item->pic }}</td>
                            @elseif($jenis==='ski')
                                <td class="text-center">{{ $item->nomor_arsip }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->tahun }}</td>
                                <td>
                                    @if($item->dokumen)
                                        <a href="{{ $item->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat</a>
                                    @endif
                                </td>
                                <td>{{ $item->pic }}</td>
                            @else
                                <td class="text-center">{{ $item->nomor_arsip }}</td>
                                <td>{{ $item->divisi }}</td>
                                <td>{{ $item->tahun }}</td>
                                <td>{{ $item->periode }}</td>
                                <td>
                                    @if($item->dokumen)
                                        <a href="{{ $item->dokumen }}" target="_blank" class="btn btn-outline-info btn-sm">Lihat</a>
                                    @endif
                                </td>
                                <td>{{ $item->pic }}</td>
                            @endif
                            <td class="text-center">
                                <a href="{{ route('smm_ski_orr.edit', ['jenis'=>$jenis,'id'=>$item->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('smm_ski_orr.destroy', ['jenis'=>$jenis,'id'=>$item->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="20" class="text-center py-5">
                                <div class="text-muted">
                                    <h5>Tidak ada data</h5>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
