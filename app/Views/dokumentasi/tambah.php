<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Tambah Data Dokumentasi</h1>
<a href="/dokumentasi" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="<?= base_url('dokumentasi/store') ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="kode_kegiatan">Kode Kegiatan</label>
        <input type="text" class="form-control" name="kode_kegiatan" id="kode_kegiatan">
    </div>
    <div class="mb-3">
        <label for="foto_video">Foto & Video</label>
        <input type="text" class="form-control" name="foto_video" id="foto_video">
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Tambah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>