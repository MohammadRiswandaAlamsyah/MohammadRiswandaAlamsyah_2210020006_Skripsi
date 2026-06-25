<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Data Sasaran</h1>
<div class="mb-3">
    <?php if (session()->get('logged_in')): ?>
        <a href="/sasaran/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    <?php endif; ?>

    <a href="/sasaran/print" target="_blank" class="btn btn-info btn-sm">
        <i class="fa fa-print"></i> Cetak Data
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success" role="alert">
    <h4 class="alert-heading">Berhasil!</h4>
    <p><?= session()->getFlashdata('success') ?></p>
    <hr>
  </div>
<?php endif ?>

<!-- Tabel data -->
<table class="table table-bordered table-hover align-middle">
    <thead>
        <tr>
            <th>No</th>
            <th>Sasaran Kegiatan</th>
            <th>Capaian Kegiatan</th>
            <th>Nama Kegiatan</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <?php if (session()->get('logged_in')): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($sasaran as $row): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= esc($row['sasaran_kegiatan']) ?></td>
            <td><?= esc($row['capaian_kegiatan']) ?></td>
            <td><?= esc($row['nama_kegiatan']) ?></td>
            <td class="text-center"><?= esc($row['tanggal']) ?></td>
            <td><?= esc($row['keterangan']) ?></td>

            <?php if (session()->get('logged_in')): ?>
            <td class="text-center">
                <a href="/sasaran/edit/<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>
                <form action="/sasaran/delete/<?= $row['id'] ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Hapus Data Ini ?');">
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
