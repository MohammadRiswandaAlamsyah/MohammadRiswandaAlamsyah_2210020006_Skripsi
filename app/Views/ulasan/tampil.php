<?php
echo $this->extend('template');
echo $this->section('content');
?>
<h1>Data Data Ulasan</h1>
<!-- Tombol aksi -->
<div class="mb-3">
    <?php if (session()->get('logged_in')): ?>
        <a href="/ulasan/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    <?php endif; ?>

    <a href="/ulasan/print" target="_blank" class="btn btn-info btn-sm">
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
            <th>Isi Ulasan</th>
            <th>Kesimpulan</th>
            <th>Kode Kegiatan</th>
            <th>Foto & Video</th>
            <?php if (session()->get('logged_in')): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($ulasan as $row): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= esc($row['isi_ulasan']) ?></td>
            <td><?= esc($row['kesimpulan']) ?></td>
            <td><?= esc($row['kode_kegiatan']) ?></td>
            <td>
                <a href="<?= $row['foto_video'] ?>" target="_blank">
                    <?= $row['foto_video'] ?>
                </a>
            </td>
            <?php if (session()->get('logged_in')): ?>
            <td class="text-center">
                <a href="/ulasan/edit/<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>
                <form action="/ulasan/delete/<?= $row['id'] ?>" method="post" style="display:inline;">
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


