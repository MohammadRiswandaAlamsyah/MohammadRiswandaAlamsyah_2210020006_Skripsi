<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Rekap Disposisi</h1>
<a href="/rekap_disposisi" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/rekap_disposisi/update/<?= $rekap_disposisi['id_rekap'] ?>" method="post">
    <div class="mb-3">
        <label for="bulan">Bulan</label>
        <input type="text" class="form-control" name="bulan" value="<?= $rekap_disposisi['bulan'] ?>" id="nama_rekap_disposisi" maxlength="50"><br>
    </div>
    <div class="mb-3">
        <label for="tahun">Tahun</label>
        <input type="text" class="form-control" name="tahun" value="<?= $rekap_disposisi['tahun'] ?>" id="tahun"><br>
    </div>
    <div class="mb-3">
        <label for="total_surat">Total Surat</label>
        <input type="text" class="form-control" name="total_surat" value="<?= $rekap_disposisi['total_surat'] ?>" id="total_surat"  maxlength="150"><br>
    </div>
    <div class="mb-3">
        <label for="total_disposisi">Total Disposisi</label>
        <input type="text" class="form-control" name="total_disposisi" value="<?= $rekap_disposisi['total_disposisi'] ?>" id="total_disposisi"  maxlength="150"><br>
    </div>
    <div class="mb-3">
        <label for="total_selesai">Total Selesai</label>
        <input type="text" class="form-control" name="total_selesai" value="<?= $rekap_disposisi['total_selesai'] ?>" id="total_selesai"  maxlength="150"><br>
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Ubah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>
<?= $this->endSection(); ?>