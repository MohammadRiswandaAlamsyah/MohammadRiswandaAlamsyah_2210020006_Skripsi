<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Kategori</h1>
<a href="/kategori" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/kategori/update/<?= $kategori['id_kategori'] ?>" method="post">
    <div class="mb-3">
        <label for="id_surat" class="form-label">Surat Masuk</label>
        <select class="form-control" name="id_surat" id="id_surat" required>
            <option value="">-- Pilih Surat Masuk --</option>
            <?php foreach ($surat_masuk as $s): ?>
                <option value="<?= esc($s['id_surat']) ?>" <?= ($s['id_surat'] == $kategori['id_surat']) ? 'selected' : '' ?>>
                    <?= esc($s['nomor_surat']) ?> (<?= esc($s['pengirim']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_disposisi" class="form-label">Disposisi</label>
        <select class="form-control" name="id_disposisi" id="id_disposisi" required>
            <option value="">-- Pilih Disposisi --</option>
            <?php foreach ($penginputan_disposisi_surat as $d): ?>
                <option value="<?= esc($d['id_disposisi']) ?>" <?= ($d['id_disposisi'] == $kategori['id_disposisi']) ? 'selected' : '' ?>>
                    <?= esc($d['ditujukan_ke']) ?> (<?= esc($d['instruksi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="sifat">Sifat</label>
        <input type="text" class="form-control" name="sifat" value="<?= $kategori['sifat'] ?>" id="sifat"><br>
    </div>
    <div class="mb-3">
        <label for="deskripsi">Deskripsi</label>
        <input type="text" class="form-control" name="deskripsi" value="<?= $kategori['deskripsi'] ?>" id="deskripsi"><br>
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Ubah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>

<!-- jQuery & Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // Inisialisasi Select2 — tanpa kolom search
    $('#id_surat').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Surat Masuk --'
    });
    $('#id_disposisi').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Disposisi --'
    });
});
</script>

<style>
/* Styling tambahan agar mirip tambah.php */
.select2-container--default .select2-selection--single {
    height: 45px;
    display: flex;
    align-items: center;
    border-radius: 8px;
    border: 1px solid #ced4da;
    transition: all 0.2s ease;
}

.select2-container--default .select2-selection--single:hover {
    border-color: #80bdff;
}

.select2-container--default .select2-results__option {
    padding: 6px 10px;
}

.select2-container--default .select2-results__option--highlighted {
    background-color: #e8f0fe;
    color: #000;
}

.select2-selection__arrow {
    height: 100% !important;
}
</style>
<?= $this->endSection(); ?>