<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Pegawai</h1>
<a href="/data_pegawai" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/data_pegawai/update/<?= $data_pegawai['id_pegawai'] ?>" method="post">
    <div class="mb-3">
        <label for="nip">NIP</label>
        <input type="text" class="form-control" name="nip" value="<?= $data_pegawai['nip'] ?>" id="nip"><br>
    </div>
    <div class="mb-3">
        <label for="nama">Nama</label>
        <input type="text" class="form-control" name="nama" value="<?= $data_pegawai['nama'] ?>" id="nama"><br>
    </div>
    <div class="mb-3">
        <label for="jabatan">Jabatan</label>
        <input type="text" class="form-control" name="jabatan" value="<?= $data_pegawai['jabatan'] ?>" id="jabatan"><br>
    </div>
     <div class="mb-3">
        <label for="bidang">Bidang</label>
        <input type="text" class="form-control" name="bidang" value="<?= $data_pegawai['bidang'] ?>" id="bidang"><br>
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Ubah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>