<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Data Detail Kegiatan</h1>

<!-- Tombol Tambah dan Cetak -->
<div class="mb-3">
    <?php if (session()->get('logged_in')): ?>
        <a href="/detailkegiatan/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    <?php endif; ?>

    <a href="/detailkegiatan/print" target="_blank" class="btn btn-info btn-sm">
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
<?php endif; ?>

<!-- Tabel Data -->
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kegiatan</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Kode Kegiatan</th>
            <th>Foto & Video</th>
            <th>Pelaksana</th>
            <th>Lokasi</th>
            <?php if (session()->get('logged_in')): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($detailkegiatan as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($row['nama_kegiatan']) ?></td>
            <td><?= esc($row['tanggal']) ?></td>
            <td><?= esc($row['keterangan']) ?></td>
            <td><?= esc($row['kode_kegiatan']) ?></td>
            <td>
                <a href="<?= $row['foto_video'] ?>" target="_blank">
                    <?= $row['foto_video'] ?>
                </a>
            </td>
            <td><?= esc($row['pelaksana']) ?></td>
            <td><?= esc($row['lokasi']) ?></td>

            <?php if (session()->get('logged_in')): ?>
            <td>
                <a href="/detailkegiatan/edit/<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>
                <form action="/detailkegiatan/delete/<?= $row['id'] ?>" method="post" style="display: inline;">
                    <?= csrf_field() ?>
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
