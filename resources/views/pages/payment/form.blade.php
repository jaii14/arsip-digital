<div class="card card-payment shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Form Data Payment</h5>
            <small class="text-white-50">Isi data pembayaran dengan lengkap</small>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ARSIP</label>
                <input type="text" name="arsip" 
                    value="{{ old('arsip', $payment->arsip ?? '') }}" 
                    class="form-control @error('arsip') is-invalid @enderror">
                @error('arsip') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">TANGGAL PEMBUATAN</label>
                <input type="date" name="tanggal_pembuatan" 
                    value="{{ old('tanggal_pembuatan', $payment->tanggal_pembuatan ?? '') }}" 
                    class="form-control @error('tanggal_pembuatan') is-invalid @enderror">
                @error('tanggal_pembuatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">JENIS DOKUMEN</label>
                <input type="text" name="jenis_dokumen" 
                    value="{{ old('jenis_dokumen', $payment->jenis_dokumen ?? '') }}" 
                    class="form-control @error('jenis_dokumen') is-invalid @enderror">
                @error('jenis_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NO. REFERENSI (SAP/RESERVASI)</label>
                <input type="text" name="no_referensi" 
                    value="{{ old('no_referensi', $payment->no_referensi ?? '') }}" 
                    class="form-control @error('no_referensi') is-invalid @enderror">
                @error('no_referensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NILAI</label>
                <input type="number" name="nilai" step="0.01"
                    value="{{ old('nilai', $payment->nilai ?? '') }}" 
                    class="form-control @error('nilai') is-invalid @enderror">
                @error('nilai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">KETERANGAN PEMBAYARAN</label>
                <textarea name="keterangan_pembayaran" rows="3" 
                    class="form-control @error('keterangan_pembayaran') is-invalid @enderror">{{ old('keterangan_pembayaran', $payment->keterangan_pembayaran ?? '') }}</textarea>
                @error('keterangan_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">URL DOKUMEN</label>
                <input type="url" name="dokumen" 
                    value="{{ old('dokumen', $payment->dokumen ?? '') }}" 
                    class="form-control @error('dokumen') is-invalid @enderror"
                    placeholder="https://example.com/file.pdf">
                <small class="text-muted">Masukkan link file dokumen</small>
                @error('dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">DISETUJUI</label>
                <input type="text" name="disetujui" 
                    value="{{ old('disetujui', $payment->disetujui ?? '') }}" 
                    class="form-control @error('disetujui') is-invalid @enderror">
                @error('disetujui') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">PENCAIRAN / PENGEMBALIAN</label>
                <input type="text" name="pencairan_pengembalian" 
                    value="{{ old('pencairan_pengembalian', $payment->pencairan_pengembalian ?? '') }}" 
                    class="form-control @error('pencairan_pengembalian') is-invalid @enderror">
                @error('pencairan_pengembalian') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">KET.</label>
                <textarea name="ket" rows="2" 
                    class="form-control @error('ket') is-invalid @enderror">{{ old('ket', $payment->ket ?? '') }}</textarea>
                @error('ket') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
