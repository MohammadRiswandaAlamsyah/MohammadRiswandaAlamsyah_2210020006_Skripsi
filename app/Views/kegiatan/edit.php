<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Kegiatan</h1>
<a href="/kegiatan" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/kegiatan/update/<?= $kegiatan['id'] ?>" method="post">
    <div class="mb-3">
        <label for="nama_kegiatan">Nama Kegiatan</label>
        <input type="text" class="form-control" name="nama_kegiatan" value="<?= $kegiatan['nama_kegiatan'] ?>" id="nama_kegiatan" maxlength="50"><br>
    </div>
    <div class="mb-3">
        <label for="tanggal">Tanggal</label>
        <input type="date" class="form-control" name="tanggal" value="<?= $kegiatan['tanggal'] ?>" id="tanggal"><br>
    </div>
    <div class="mb-3">
        <label for="keterangan">Keterangan</label>
        <input type="text" class="form-control" name="keterangan" value="<?= $kegiatan['keterangan'] ?>" id="keterangan"  maxlength="150"><br>
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Ubah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>