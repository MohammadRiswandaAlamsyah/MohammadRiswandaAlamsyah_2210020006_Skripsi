<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<h1>Perbaharui Data Sasaran</h1>

<a href="<?= base_url('sasaran') ?>" class="btn btn-info btn-sm mb-3">
    <i class="fa fa-arrow-left"></i> Kembali ke Data
</a>

<form action="<?= base_url('sasaran/update/' . $sasaran['id']) ?>" method="post">
    <?= csrf_field() ?>

    <!-- Input Sasaran Kegiatan -->
    <div class="mb-3">
        <label for="sasaran_kegiatan" class="form-label">Sasaran Kegiatan</label>
        <input type="text" class="form-control" name="sasaran_kegiatan" id="sasaran_kegiatan" 
               value="<?= esc($sasaran['sasaran_kegiatan']) ?>" maxlength="150" required>
    </div>

    <!-- Input Capaian Kegiatan -->
    <div class="mb-3">
        <label for="capaian_kegiatan" class="form-label">Capaian Kegiatan</label>
        <input type="text" class="form-control" name="capaian_kegiatan" id="capaian_kegiatan" 
               value="<?= esc($sasaran['capaian_kegiatan']) ?>" maxlength="150" required>
    </div>

    <!-- Dropdown Kegiatan -->
    <div class="mb-3">
        <label for="kegiatan_id" class="form-label">Nama Kegiatan</label>
        <select class="form-control" name="kegiatan_id" id="kegiatan_id" required>
            <option value="">-- Pilih Kegiatan --</option>
            <?php foreach ($kegiatan as $k): ?>
                <option value="<?= esc($k['id']) ?>" <?= ($k['id'] == $sasaran['kegiatan_id']) ? 'selected' : '' ?>>
                    <?= esc($k['nama_kegiatan']) ?> (<?= esc($k['tanggal']) ?>)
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
    $('#kegiatan_id').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Kegiatan --'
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
