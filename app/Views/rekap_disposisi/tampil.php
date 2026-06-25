<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Rekap Disposisi</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <a href="/rekap_disposisi/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/rekap_disposisi/print" target="_blank" class="btn btn-info btn-sm">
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
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Total Surat</th>
            <th>Total Disposisi</th>
            <th>Total Selesai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($rekap_disposisi as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['bulan'] ?></td>
            <td><?= $row['tahun'] ?></td>
            <td><?= $row['total_surat'] ?></td>
            <td><?= $row['total_disposisi'] ?></td>
            <td><?= $row['total_selesai'] ?></td>

            <td>
                <a href="/rekap_disposisi/edit/<?= $row['id_rekap'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/rekap_disposisi/delete/<?= $row['id_rekap'] ?>" method="post" style="display: inline;">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus Data Ini ?');">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection(); ?>
