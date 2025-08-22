<div class="form-group mb-2">
    <label>No Arsip</label>
    <input type="number" name="nomor_arsip" class="form-control" value="{{ old('nomor_arsip', $mutasi->nomor_arsip ?? '') }}" required>
</div>
<div class="form-group mb-2">
    <label>Nomor Surat</label>
    <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $mutasi->nomor_surat ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Tanggal Surat</label>
    <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $mutasi->tanggal_surat ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $mutasi->nama ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>NIK</label>
    <input type="text" name="nik" class="form-control" value="{{ old('nik', $mutasi->nik ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Jabatan</label>
    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $mutasi->jabatan ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Level</label>
    <input type="text" name="level" class="form-control" value="{{ old('level', $mutasi->level ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Unit Kerja Lama</label>
    <input type="text" name="unit_kerja_lama" class="form-control" value="{{ old('unit_kerja_lama', $mutasi->unit_kerja_lama ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Unit Kerja Baru</label>
    <input type="text" name="unit_kerja_baru" class="form-control" value="{{ old('unit_kerja_baru', $mutasi->unit_kerja_baru ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>TMT</label>
    <input type="date" name="tmt" class="form-control" value="{{ old('tmt', $mutasi->tmt ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>Dokumen</label>
    <input type="text" name="dokumen" class="form-control" value="{{ old('dokumen', $mutasi->dokumen ?? '') }}">
</div>
<div class="form-group mb-2">
    <label>PIC</label>
    <input type="text" name="pic" class="form-control" value="{{ old('pic', $mutasi->pic ?? '') }}">
</div>
