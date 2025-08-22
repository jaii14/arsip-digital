<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Form Surat Masuk</h5>
            <small class="text-white-50">Isi data surat masuk dengan lengkap</small>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Nomor Arsip</label>
                <input type="text" name="nomor_arsip"
                    value="{{ old('nomor_arsip', $suratmasuk->nomor_arsip ?? '') }}"
                    class="form-control @error('nomor_arsip') is-invalid @enderror"
                    placeholder="Masukkan nomor arsip">
                @error('nomor_arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Nomor Surat</label>
                <input type="text" name="nomor_surat"
                    value="{{ old('nomor_surat', $suratmasuk->nomor_surat ?? '') }}"
                    class="form-control @error('nomor_surat') is-invalid @enderror"
                    placeholder="Masukkan nomor surat">
                @error('nomor_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Surat</label>
                <input type="date" name="tanggal_surat"
                    value="{{ old('tanggal_surat', $suratmasuk->tanggal_surat ?? '') }}"
                    class="form-control @error('tanggal_surat') is-invalid @enderror">
                @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Perihal</label>
                <input type="text" name="perihal"
                    value="{{ old('perihal', $suratmasuk->perihal ?? '') }}"
                    class="form-control @error('perihal') is-invalid @enderror"
                    placeholder="Masukkan perihal surat">
                @error('perihal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Dari</label>
                <input type="text" name="dari"
                    value="{{ old('dari', $suratmasuk->dari ?? '') }}"
                    class="form-control @error('dari') is-invalid @enderror"
                    placeholder="Asal surat">
                @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tujuan</label>
                <input type="text" name="tujuan"
                    value="{{ old('tujuan', $suratmasuk->tujuan ?? '') }}"
                    class="form-control @error('tujuan') is-invalid @enderror"
                    placeholder="Tujuan surat">
                @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Klasifikasi</label>
                <input type="text" name="klasifikasi"
                    value="{{ old('klasifikasi', $suratmasuk->klasifikasi ?? '') }}"
                    class="form-control @error('klasifikasi') is-invalid @enderror"
                    placeholder="Klasifikasi surat">
                @error('klasifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">PIC</label>
                <input type="text" name="pic"
                    value="{{ old('pic', $suratmasuk->pic ?? '') }}"
                    class="form-control @error('pic') is-invalid @enderror"
                    placeholder="Person In Charge">
                @error('pic') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">URL Dokumen</label>
                <input type="url" name="dokumen"
                    value="{{ old('dokumen', $suratmasuk->dokumen ?? '') }}"
                    class="form-control @error('dokumen') is-invalid @enderror"
                    placeholder="https://example.com/file.pdf">
                <small class="text-muted">Masukkan link file dokumen</small>
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
