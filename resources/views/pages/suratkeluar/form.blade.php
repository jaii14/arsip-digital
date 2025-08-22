<div class="card card-suratkeluar shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Form Data Arsip Surat Keluar</h5>
            <small class="text-white-50">Isi data arsip dengan lengkap</small>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">NOMOR ARSIP</label>
                <input type="text" name="nomor_arsip"
                    value="{{ old('nomor_arsip', $suratkeluar->nomor_arsip ?? '') }}"
                    class="form-control @error('nomor_arsip') is-invalid @enderror"
                    placeholder="Masukkan nomor arsip">
                @error('nomor_arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NOMOR SURAT</label>
                <input type="text" name="nomor_surat"
                    value="{{ old('nomor_surat', $suratkeluar->nomor_surat ?? '') }}"
                    class="form-control @error('nomor_surat') is-invalid @enderror"
                    placeholder="Masukkan nomor surat">
                @error('nomor_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">TANGGAL SURAT</label>
                <input type="date" name="tanggal_surat"
                    value="{{ old('tanggal_surat', $suratkeluar->tanggal_surat ?? '') }}"
                    class="form-control @error('tanggal_surat') is-invalid @enderror">
                @error('tanggal_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">PERIHAL</label>
                <input type="text" name="perihal"
                    value="{{ old('perihal', $suratkeluar->perihal ?? '') }}"
                    class="form-control @error('perihal') is-invalid @enderror"
                    placeholder="Masukkan perihal">
                @error('perihal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">DARI</label>
                <input type="text" name="dari"
                    value="{{ old('dari', $suratkeluar->dari ?? '') }}"
                    class="form-control @error('dari') is-invalid @enderror"
                    placeholder="Masukkan asal pengirim">
                @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">TUJUAN</label>
                <input type="text" name="tujuan"
                    value="{{ old('tujuan', $suratkeluar->tujuan ?? '') }}"
                    class="form-control @error('tujuan') is-invalid @enderror"
                    placeholder="Masukkan tujuan surat">
                @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">URL DOKUMEN</label>
                <input type="url" name="dokumen"
                    value="{{ old('dokumen', $suratkeluar->dokumen ?? '') }}"
                    class="form-control @error('dokumen') is-invalid @enderror"
                    placeholder="https://example.com/file.pdf">
                <small class="text-muted d-block mt-1">Masukkan link file dokumen</small>
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">KLASIFIKASI</label>
                <input type="text" name="klasifikasi"
                    value="{{ old('klasifikasi', $suratkeluar->klasifikasi ?? '') }}"
                    class="form-control @error('klasifikasi') is-invalid @enderror"
                    placeholder="Masukkan klasifikasi">
                @error('klasifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">PIC</label>
                <input type="text" name="pic"
                    value="{{ old('pic', $suratkeluar->pic ?? '') }}"
                    class="form-control @error('pic') is-invalid @enderror"
                    placeholder="Masukkan PIC">
                @error('pic') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>
</div>
