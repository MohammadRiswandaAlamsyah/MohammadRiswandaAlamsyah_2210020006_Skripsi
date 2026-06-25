<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Ringkasan Kinerja Pengelolaan Surat</h1>
<a href="/rkp" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/rkp/update/<?= $rkp['id_rkp'] ?>" method="post">
    <div class="mb-3">
        <label for="id_disposisi" class="form-label">Disposisi</label>
        <select class="form-control" name="id_disposisi" id="id_disposisi" required>
            <option value="">-- Pilih Disposisi --</option>
            <?php foreach ($penginputan_disposisi_surat as $d): ?>
                <option value="<?= esc($d['id_disposisi']) ?>" <?= ($d['id_disposisi'] == $rkp['id_disposisi']) ? 'selected' : '' ?>>
                    <?= esc($d['ditujukan_ke']) ?> (<?= esc($d['instruksi']) ?>, <?= esc($d['tanggal_disposisi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_monitoring" class="form-label">Monitoring Hasil Disposisi Surat</label>
        <select class="form-control" name="id_monitoring" id="id_monitoring" required>
            <option value="">-- Pilih Monitoring Hasil Disposisi Surat --</option>
            <?php foreach ($monitoring_hasil_disposisi_surat as $s): ?>
                <option value="<?= esc($s['id_monitoring']) ?>" <?= ($s['id_monitoring'] == $rkp['id_monitoring']) ? 'selected' : '' ?>>
                    <?= esc($s['ditujukan_ke']) ?>
                    -
                    <?= esc($s['instruksi']) ?>
                    -
                    <?= esc($s['tanggal_disposisi']) ?>
                    -
                    <?= esc($s['waktu_penyelesaian']) ?> Hari
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="catatan">Catatan</label>
        <input type="text" class="form-control" name="catatan" value="<?= $rkp['catatan'] ?>" id="catatan"><br>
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
    $('#id_disposisi').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Disposisi --'
    });
    $('#id_monitoring').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Monitoring Hasil Disposisi Surat --'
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