<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data User Sistem</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <a href="/user_sistem/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/user_sistem/print" target="_blank" class="btn btn-info btn-sm">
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
            <th>Username</th>
            <th>Password</th>
            <th>Role</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Bidang</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($user_sistem as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['password'] ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= $row['nip'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jabatan'] ?></td>
            <td><?= $row['bidang'] ?></td>
            <td><?= $row['status'] ?></td>

            <td>
                <a href="/user_sistem/edit/<?= $row['id_user'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/user_sistem/delete/<?= $row['id_user'] ?>" method="post" style="display: inline;">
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
