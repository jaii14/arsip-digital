<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h5 class="mb-0">Form Data {{ strtoupper($jenis) }}</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NOMOR ARSIP</label>
                <input type="text"
                    name="nomor_arsip"
                    value="{{ old('nomor_arsip', $item->nomor_arsip ?? '') }}"
                    class="form-control @error('nomor_arsip') is-invalid @enderror"
                    placeholder="Masukkan nomor arsip">
                @error('nomor_arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @if($jenis==='smm')
                <div class="col-md-6">
                    <label class="form-label">KODE</label>
                    <input type="text" name="kode" value="{{ old('kode', $item->kode ?? '') }}"
                        class="form-control @error('kode') is-invalid @enderror" placeholder="Masukkan kode">
                    @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">TAHUN</label>
                    <input type="number" name="tahun" value="{{ old('tahun', $item->tahun ?? '') }}"
                        class="form-control @error('tahun') is-invalid @enderror">
                    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">JUDUL DOKUMEN</label>
                    <input type="text" name="judul_dokumen" value="{{ old('judul_dokumen', $item->judul_dokumen ?? '') }}"
                        class="form-control @error('judul_dokumen') is-invalid @enderror">
                    @error('judul_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            @elseif($jenis==='ski')
                <div class="col-md-6">
                    <label class="form-label">NAMA</label>
                    <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}"
                        class="form-control @error('nama') is-invalid @enderror">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $item->nik ?? '') }}"
                        class="form-control @error('nik') is-invalid @enderror">
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">TAHUN</label>
                    <input type="number" name="tahun" value="{{ old('tahun', $item->tahun ?? '') }}"
                        class="form-control @error('tahun') is-invalid @enderror">
                    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            @else
                <div class="col-md-6">
                    <label class="form-label">DIVISI</label>
                    <input type="text" name="divisi" value="{{ old('divisi', $item->divisi ?? '') }}"
                        class="form-control @error('divisi') is-invalid @enderror">
                    @error('divisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">TAHUN</label>
                    <input type="number" name="tahun" value="{{ old('tahun', $item->tahun ?? '') }}"
                        class="form-control @error('tahun') is-invalid @enderror">
                    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">PERIODE</label>
                    <input type="text" name="periode" value="{{ old('periode', $item->periode ?? '') }}"
                        class="form-control @error('periode') is-invalid @enderror">
                    @error('periode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endif

            <div class="col-md-6">
                <label class="form-label">URL DOKUMEN</label>
                <input type="url" name="dokumen" value="{{ old('dokumen', $item->dokumen ?? '') }}"
                    class="form-control @error('dokumen') is-invalid @enderror" placeholder="https://example.com/file.pdf">
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">PIC</label>
                <input type="text" name="pic" value="{{ old('pic', $item->pic ?? '') }}"
                    class="form-control @error('pic') is-invalid @enderror">
                @error('pic') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
