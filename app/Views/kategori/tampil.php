<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Kategori</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <a href="/kategori/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/kategori/print?sifat=<?= $sifat ?? '' ?>"
    target="_blank"
    class="btn btn-info btn-sm">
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

<form method="get" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <select name="sifat" class="form-control">
                <option value="">-- Sifat Surat --</option>
                <option value="Biasa" <?= ($sifat ?? '') == 'Biasa' ? 'selected' : '' ?>>
                    Biasa
                </option>
                <option value="Penting" <?= ($sifat ?? '') == 'Penting' ? 'selected' : '' ?>>
                    Penting
                </option>
                <option value="Segera" <?= ($sifat ?? '') == 'Segera' ? 'selected' : '' ?>>
                    Segera
                </option>
                <option value="Rahasia" <?= ($sifat ?? '') == 'Rahasia' ? 'selected' : '' ?>>
                    Rahasia
                </option>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                Tampilkan
            </button>
        </div>
    </div>
</form>

<!-- Tabel data -->
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Surat</th>
            <th>Pengirim</th>
            <th>Isi Disposisi</th>
            <th>Diarahkan Kepada</th>
            <th>Sifat</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($kategori as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nomor_surat'] ?></td>
            <td><?= $row['pengirim'] ?></td>
            <td><?= $row['instruksi'] ?></td>
            <td><?= $row['ditujukan_ke'] ?></td>
            <td><?= $row['sifat'] ?></td>
            <td><?= $row['deskripsi'] ?></td>
            <td>
                <a href="/kategori/edit/<?= $row['id_kategori'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/kategori/delete/<?= $row['id_kategori'] ?>" method="post" style="display: inline;">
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
