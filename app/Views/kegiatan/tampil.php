<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Kegiatan</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
    <?php if (session()->get('logged_in')): ?>
        <!-- Kalau admin udah login -->
        <a href="/kegiatan/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    <?php endif; ?>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/kegiatan/print" target="_blank" class="btn btn-info btn-sm">
        <i class="fa fa-print"></i> Cetak Data
    </a>
</div>

<!-- Pesan sukses -->
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Berhasil!</h4>
    <p><?= session()->getFlashdata('success') ?></p>
    <hr>
  </div>
<?php endif ?>

<!-- Tabel data -->
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kegiatan</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <?php if (session()->get('logged_in')): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($kegiatan as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_kegiatan'] ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['keterangan'] ?></td>

            <?php if (session()->get('logged_in')): ?>
            <td>
                <a href="/kegiatan/edit/<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/kegiatan/delete/<?= $row['id'] ?>" method="post" style="display: inline;">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus Data Ini ?');">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection(); ?>
