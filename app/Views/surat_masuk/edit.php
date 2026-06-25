<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Surat Masuk</h1>
<a href="/surat_masuk" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/surat_masuk/update/<?= $surat_masuk['id_surat'] ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nomor_surat">Nomor Surat</label>
        <input type="text" class="form-control" name="nomor_surat" value="<?= $surat_masuk['nomor_surat'] ?>" id="nomor_surat"><br>
    </div>
    <div class="mb-3">
        <label for="tanggal_surat">Tanggal Surat</label>
        <input type="date" class="form-control" name="tanggal_surat" value="<?= $surat_masuk['tanggal_surat'] ?>" id="tanggal_surat"><br>
    </div>
    <div class="mb-3">
        <label for="tanggal_diterima">Diterima Tanggal</label>
        <input type="date" class="form-control" name="tanggal_diterima" value="<?= $surat_masuk['tanggal_diterima'] ?>" id="tanggal_diterima"><br>
    </div>
    <div class="mb-3">
        <label for="pengirim">Pengirim</label>
        <input type="text" class="form-control" name="pengirim" value="<?= $surat_masuk['pengirim'] ?>" id="pengirim"><br>
    </div>
    <div class="mb-3">
        <label for="perihal">Perihal</label>
        <input type="text" class="form-control" name="perihal" value="<?= $surat_masuk['perihal'] ?>" id="perihal"><br>
    </div>
    <div class="mb-3">
        <label for="no_urut_penerimaan">No. Urut Penerimaan</label>
        <input type="text" class="form-control" name="no_urut_penerimaan" value="<?= $surat_masuk['no_urut_penerimaan'] ?>" id="no_urut_penerimaan"><br>
    </div>
    <div class="mb-3">
        <label for="file_surat">File Surat</label>
        <input type="file" class="form-control" name="file_surat" id="file_surat">
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Ubah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>