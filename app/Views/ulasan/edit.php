<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<h1>Perbaharui Data Ulasan</h1>

<a href="<?= base_url('ulasan') ?>" class="btn btn-info btn-sm mb-3">
    <i class="fa fa-arrow-left"></i> Kembali ke Data
</a>

<form action="<?= base_url('ulasan/update/' . $ulasan['id']) ?>" method="post">
    <?= csrf_field() ?>

    <!-- Input Isi Ulasan -->
    <div class="mb-3">
        <label for="isi_ulasan" class="form-label">Isi Ulasan</label>
        <input type="text" class="form-control" name="isi_ulasan" id="isi_ulasan" 
               value="<?= esc($ulasan['isi_ulasan']) ?>" maxlength="150" required>
    </div>

    <!-- Input Ulasan -->
    <div class="mb-3">
        <label for="kesimpulan" class="form-label">Kesimpulan</label>
        <input type="text" class="form-control" name="kesimpulan" id="kesimpulan" 
               value="<?= esc($ulasan['kesimpulan']) ?>" maxlength="150" required>
    </div>

    <!-- Dropdown Dokumentasi -->
    <div class="mb-3">
        <label for="dokumentasi_id" class="form-label">Dokumentasi</label>
        <select class="form-control" name="dokumentasi_id" id="dokumentasi_id" required>
            <option value="">-- Pilih Dokumentasi --</option>
            <?php foreach ($dokumentasi as $d): ?>
                <option value="<?= esc($d['id']) ?>" <?= ($d['id'] == $ulasan['dokumentasi_id']) ? 'selected' : '' ?>>
                    <?= esc($d['kode_kegiatan']) ?> (<?= esc($d['foto_video']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Ubah</button>
    <a href="<?= base_url('ulasan') ?>" class="btn btn-secondary">Batal</a>
</form>

<!-- jQuery & Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi Select2 — tanpa kolom search

    $('#dokumentasi_id').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Dokumentasi --'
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

<?= $this->endSection() ?>
