<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Tambah Data Rekap Disposisi</h1>
<a href="/rekap_disposisi" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/rekap_disposisi/store" method="post">
    <div class="mb-3">
        <label for="bulan">Bulan</label>
        <input type="text" class="form-control" name="bulan" id="bulan" maxlength="50">
    </div>
    <div class="mb-3">
        <label for="tahun">Tahun</label>
        <input type="text" class="form-control" name="tahun" id="tahun">
    </div>
    <div class="mb-3">
        <label for="total_surat">Total Surat</label>
        <input type="text" class="form-control" name="total_surat" id="total_surat">
    </div>
    <div class="mb-3">
        <label for="total_disposisi">Total Disposisi</label>
        <input type="text" class="form-control" name="total_disposisi" id="total_disposisi">
    </div>
    <div class="mb-3">
        <label for="total_selesai">Total Selesai</label>
        <input type="text" class="form-control" name="total_selesai" id="total_selesai">
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Tambah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>