<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Tambah Data Disposisi Per Pejabat</h1>
<a href="/disposisi_per_pejabat" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/disposisi_per_pejabat/store" method="post">
    <div class="mb-3">
        <label for="id_disposisi" class="form-label">Disposisi</label>
        <select class="form-control" name="id_disposisi" id="id_disposisi" required>
            <option value="">-- Pilih Disposisi --</option>
            <?php foreach ($penginputan_disposisi_surat as $d): ?>
                <option value="<?= esc($d['id_disposisi']) ?>">
                    <?= esc($d['ditujukan_ke']) ?> (<?= esc($d['instruksi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_arsip_surat" class="form-label">Tanggal Arsip</label>
        <select class="form-control" name="id_arsip_surat" id="id_arsip_surat">
            <option value="">-- Pilih Tanggal --</option>
            <?php foreach ($arsip_surat as $p): ?>
                <option value="<?= esc($p['id_arsip']) ?>">
                    <?= esc($p['tanggal_arsip']) ?> (<?= esc($p['keterangan']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="status">Status</label>
        <input type="text" class="form-control" name="status" id="status">
    </div>
    <button type="submit" name="simpan" class="btn btn-success btn-sm">Tambah</button>
    <button type="reset" class="btn btn-secondary btn-sm">Batal</button>
</form>


<!-- jQuery & Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // Inisialisasi Select2 — tanpa kolom search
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