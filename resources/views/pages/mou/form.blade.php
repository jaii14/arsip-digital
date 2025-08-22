<div class="card card-mou shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Form Data MOU</h5>
            <small class="text-white-50">Isi data MOU / dokumen dengan lengkap</small>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NOMOR ARSIP</label>
                <input
                    type="text"
                    name="nomor_arsip"
                    value="{{ old('nomor_arsip', $mou->nomor_arsip ?? '') }}"
                    class="form-control @error('nomor_arsip') is-invalid @enderror"
                    placeholder="Masukkan nomor arsip">
                @error('nomor_arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">TANGGAL DOKUMEN</label>
                <input
                    type="date"
                    name="tanggal_dokumen"
                    value="{{ old('tanggal_dokumen', $mou->tanggal_dokumen ?? '') }}"
                    class="form-control @error('tanggal_dokumen') is-invalid @enderror">
                @error('tanggal_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NAMA DOKUMEN</label>
                <input
                    type="text"
                    name="nama_dokumen"
                    value="{{ old('nama_dokumen', $mou->nama_dokumen ?? '') }}"
                    class="form-control @error('nama_dokumen') is-invalid @enderror"
                    placeholder="Masukkan nama dokumen">
                @error('nama_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
    <label class="form-label">Jenis</label>
    <select
        name="jenis"
        class="form-control @error('jenis') is-invalid @enderror">
        <option value="">-- Pilih Jenis --</option>
        <option value="MOU" {{ old('jenis', $mou->jenis ?? '') == 'MOU' ? 'selected' : '' }}>MOU</option>
        <option value="Dokumen Lainnya" {{ old('jenis', $mou->jenis ?? '') == 'Dokumen Lainnya' ? 'selected' : '' }}>Dokumen Lainnya</option>
    </select>
    @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>


            <div class="col-md-6">
                <label class="form-label">URL DOKUMEN</label>
                <input
                    type="url"
                    name="dokumen"
                    value="{{ old('dokumen', $mou->dokumen ?? '') }}"
                    class="form-control @error('dokumen') is-invalid @enderror"
                    placeholder="https://example.com/file.pdf">
                <small class="text-muted d-block mt-1">Masukkan link file dokumen</small>
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">PIC</label>
                <input
                    type="text"
                    name="pic"
                    value="{{ old('pic', $mou->pic ?? '') }}"
                    class="form-control @error('pic') is-invalid @enderror"
                    placeholder="Masukkan nama PIC">
                @error('pic') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
