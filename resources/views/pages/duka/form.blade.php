<div class="card card-duka shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Form Data Arsip</h5>
            <small class="text-white-50">Isi data arsip dengan lengkap</small>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NOMOR ARSIP</label>
                <input
                    type="text"
                    name="nomor_arsip"
                    value="{{ old('nomor_arsip', $duka->nomor_arsip ?? '') }}"
                    class="form-control @error('nomor_arsip') is-invalid @enderror"
                    placeholder="Masukkan nomor arsip">
                @error('nomor_arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NOMOR SURAT</label>
                <input
                    type="text"
                    name="nomor_surat"
                    value="{{ old('nomor_surat', $duka->nomor_surat ?? '') }}"
                    class="form-control @error('nomor_surat') is-invalid @enderror"
                    placeholder="Masukkan nomor surat">
                @error('nomor_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">TANGGAL SURAT</label>
                <input
                    type="date"
                    name="tanggal_surat"
                    value="{{ old('tanggal_surat', $duka->tanggal_surat ?? '') }}"
                    class="form-control @error('tanggal_surat') is-invalid @enderror">
                @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">URL DOKUMEN</label>
                <input
                    type="url"
                    name="dokumen"
                    value="{{ old('dokumen', $duka->dokumen ?? '') }}"
                    class="form-control @error('dokumen') is-invalid @enderror"
                    placeholder="https://example.com/file.pdf">
                <small class="text-muted d-block mt-1">Masukkan link file dokumen</small>
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">URAIAN</label>
                <textarea
                    name="uraian"
                    class="form-control @error('uraian') is-invalid @enderror"
                    rows="3"
                    placeholder="Masukkan uraian...">{{ old('uraian', $duka->uraian ?? '') }}</textarea>
                @error('uraian') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
