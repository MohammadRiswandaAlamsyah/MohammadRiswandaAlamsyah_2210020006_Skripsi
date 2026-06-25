<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Pegawai</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <a href="/data_pegawai/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/data_pegawai/print" target="_blank" class="btn btn-info btn-sm">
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
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Bidang</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data_pegawai as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nip'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jabatan'] ?></td>
            <td><?= $row['bidang'] ?></td>
            <td>
                <a href="/data_pegawai/edit/<?= $row['id_pegawai'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/data_pegawai/delete/<?= $row['id_pegawai'] ?>" method="post" style="display: inline;">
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
