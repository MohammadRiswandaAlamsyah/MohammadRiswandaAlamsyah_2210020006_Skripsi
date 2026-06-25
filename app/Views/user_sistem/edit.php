<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Perbaharui Data User Sistem</h1>
<a href="/user_sistem" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Data</a>
<form action="/user_sistem/update/<?= $user_sistem['id_user'] ?>" method="post">
    <div class="mb-3">
        <label for="username">Username</label>
        <input type="text" class="form-control" name="username" value="<?= $user_sistem['username'] ?>" id="nama_user_sistem" maxlength="50"><br>
    </div>
    <div class="mb-3">
        <label for="password">Password</label>
        <input type="text" class="form-control" name="password" value="<?= $user_sistem['password'] ?>" id="password"><br>
    </div>
    <div class="mb-3">
        <label for="role">Role</label>
        <input type="text" class="form-control" name="role" value="<?= $user_sistem['role'] ?>" id="role"  maxlength="150"><br>
    </div>
    <div class="mb-3">
        <label for="id_pegawai" class="form-label">Pegawai</label>
        <select class="form-control" name="id_pegawai" id="id_pegawai" required>
            <option value="">-- Pilih Pegawai --</option>
            <?php foreach ($data_pegawai as $p): ?>
                <option value="<?= esc($p['id_pegawai']) ?>" <?= ($p['id_pegawai'] == $user_sistem['id_pegawai']) ? 'selected' : '' ?>>
                    <?= esc($p['bidang']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="status">Status</label>
        <input type="text" class="form-control" name="status" value="<?= $user_sistem['status'] ?>" id="status"  maxlength="150"><br>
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

    $('#id_pegawai').select2({
        width: '100%',
        minimumResultsForSearch: Infinity,
        placeholder: '-- Pilih Bidang --'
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