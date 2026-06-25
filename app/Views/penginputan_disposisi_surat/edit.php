<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data Penginputan Disposisi Surat</h1>
<a href="/penginputan_disposisi_surat" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/penginputan_disposisi_surat/update/<?= $penginputan_disposisi_surat['id_disposisi'] ?>" method="post">
    <!-- Dropdown Surat Masuk -->
    <div class="mb-3">
        <label for="id_surat" class="form-label">Surat Masuk</label>
        <select class="form-control" name="id_surat" id="id_surat" required>
            <option value="">-- Pilih Surat --</option>
            <?php foreach ($surat_masuk as $s): ?>
                <option value="<?= esc($s['id_surat']) ?>" <?= ($s['id_surat'] == $penginputan_disposisi_surat['id_surat']) ? 'selected' : '' ?>>
                    <?= esc($s['nomor_surat']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="tanggal_disposisi">Tanggal Disposisi</label>
        <input type="date" class="form-control" name="tanggal_disposisi" value="<?= $penginputan_disposisi_surat['tanggal_disposisi'] ?>" id="tanggal_disposisi"><br>
    </div>
    
    <?php
    // Ubah string dari database menjadi array
    $selected = explode(',', $penginputan_disposisi_surat['ditujukan_ke']);
    $selected = array_map('trim', $selected); 
    ?>

    <div class="mb-3">
        <label class="form-label">Diarahkan Kepada</label><br>

        <?php 
        $options = ["Sekretaris", "Kabid PPA", "Kabid PUHA", "Kabid KHPK", "Kabid KB", "Kabid UPTD PPA"];
        foreach ($options as $opt): 
        ?>
            <label style="margin-right:15px;">
                <input 
                    type="checkbox" 
                    name="ditujukan_ke[]" 
                    value="<?= $opt ?>" 
                    <?= in_array($opt, $selected) ? 'checked' : '' ?>
                >
                <?= $opt ?>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="mb-3">
        <label for="instruksi">Isi Disposisi</label>
        <input type="text" class="form-control" name="instruksi" value="<?= $penginputan_disposisi_surat['instruksi'] ?>" id="instruksi"><br>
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
        placeholder: '-- Pilih Surat --'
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
