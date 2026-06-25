<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Tambah Data Pegawai</h1>
<a href="/data_pegawai" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/data_pegawai/store" method="post">
    <div class="mb-3">
        <label for="nip">NIP</label>
        <input type="text" class="form-control" name="nip" id="nip">
    </div>
    <div class="mb-3">
        <label for="nama">Nama</label>
        <input type="text" class="form-control" name="nama" id="nama">
    </div>
   <div class="mb-3">
        <label for="jabatan">Jabatan</label>
        <input type="text" class="form-control" name="jabatan" id="jabatan">
    </div>
    <div class="mb-3">
        <label for="bidang">Bidang</label>
        <input type="text" class="form-control" name="bidang" id="bidang">
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Tambah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>