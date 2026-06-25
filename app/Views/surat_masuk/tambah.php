<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Tambah Data Surat Masuk</h1>
<a href="/surat_masuk" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/surat_masuk/store" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nomor_surat">Nomor Surat</label>
        <input type="text" class="form-control" name="nomor_surat" id="nomor_surat">
    </div>
    <div class="mb-3">
        <label for="tanggal_surat">Tanggal Surat</label>
        <input type="date" class="form-control" name="tanggal_surat" id="tanggal_surat">
    </div>
    <div class="mb-3">
        <label for="tanggal_diterima">Diterima Tanggal</label>
        <input type="date" class="form-control" name="tanggal_diterima" id="tanggal_diterima">
    </div>
    <div class="mb-3">
        <label for="pengirim">Pengirim</label>
        <input type="text" class="form-control" name="pengirim" id="pengirim">
    </div>
    <div class="mb-3">
        <label for="perihal">Perihal</label>
        <input type="text" class="form-control" name="perihal" id="perihal">
    </div>
    <div class="mb-3">
        <label for="no_urut_penerimaan">No. urut Penerimaan</label>
        <input type="text" class="form-control" name="no_urut_penerimaan" id="no_urut_penerimaan">
    </div>
    <div class="mb-3">
        <label for="file_surat">File Surat</label>
        <input type="file" class="form-control" name="file_surat" id="file_surat" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Tambah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>