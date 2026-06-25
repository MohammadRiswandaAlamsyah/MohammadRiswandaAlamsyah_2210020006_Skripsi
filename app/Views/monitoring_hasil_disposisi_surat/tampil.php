<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Monitoring Hasil Disposisi Surat</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <a href="/monitoring_hasil_disposisi_surat/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>

    <!-- Tombol Cetak selalu muncul -->
    <a href="/monitoring_hasil_disposisi_surat/print?tanggal_awal=<?= $tanggal_awal ?>&tanggal_akhir=<?= $tanggal_akhir ?>"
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

<form method="get" action="<?= current_url() ?>" class="mb-3">
    <div class="row">

        <div class="col-md-3">
            <label>Tanggal Mulai</label>
            <input type="date"
                   name="tanggal_awal"
                   class="form-control"
                   value="<?= $_GET['tanggal_awal'] ?? '' ?>">
        </div>

        <div class="col-md-3">
            <label>Tanggal Selesai</label>
            <input type="date"
                   name="tanggal_akhir"
                   class="form-control"
                   value="<?= $_GET['tanggal_akhir'] ?? '' ?>">
        </div>

        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Tampilkan
            </button>
        </div>

    </div>
</form>

<!-- Tabel data -->
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Diarahkan Kepada</th>
            <th>Isi Disposisi</th>
            <th>Tanggal Disposisi</th>
            <th>Tanggal Arsip</th>
            <th>Waktu Penyelesaian</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($monitoring_hasil_disposisi_surat as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['ditujukan_ke'] ?></td>
            <td><?= $row['instruksi'] ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_disposisi'])) ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_arsip'])) ?></td>
            <td><?= $row['waktu_penyelesaian'] ?> Hari</td>
            <td>
                <a href="/monitoring_hasil_disposisi_surat/edit/<?= $row['id_monitoring'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/monitoring_hasil_disposisi_surat/delete/<?= $row['id_monitoring'] ?>" method="post" style="display: inline;">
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

