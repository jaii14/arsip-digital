<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h5 class="mb-0">Form Data Driver Direksi</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">NO ARSIP</label>
                <input type="text" name="no_arsip" value="{{ old('no_arsip', $driverdireksi->no_arsip ?? '') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">TANGGAL PEMBUATAN</label>
                <input type="date" name="tanggal_pembuatan" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">JENIS DOKUMEN</label>
                <input type="text" name="jenis_dokumen" value="{{ old('jenis_dokumen', $driverdireksi->jenis_dokumen ?? '') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">NO REFERENSI PD SAP</label>
                <input type="text" name="no_referensi_pd_sap" value="{{ old('no_referensi_pd_sap', $driverdireksi->no_referensi_pd_sap ?? '') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">NILAI</label>
                <input type="number" name="nilai" value="{{ old('nilai', $driverdireksi->nilai ?? '') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">KETERANGAN PEMBAYARAN</label>
                <input type="text" name="keterangan_pembayaran" value="{{ old('keterangan_pembayaran', $driverdireksi->keterangan_pembayaran ?? '') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">URL DOKUMEN</label>
                <input type="url" name="dokumen" value="{{ old('dokumen', $driverdireksi->dokumen ?? '') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">DISETUJUI</label>
                <input type="text" name="disetujui" value="{{ old('disetujui', $driverdireksi->disetujui ?? '') }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">PENCAIRAN</label>
                <input type="text" name="pencairan" value="{{ old('pencairan', $driverdireksi->pencairan ?? '') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">KET</label>
                <input type="text" name="ket" value="{{ old('ket', $driverdireksi->ket ?? '') }}" class="form-control">
            </div>
        </div>
    </div>
</div>
