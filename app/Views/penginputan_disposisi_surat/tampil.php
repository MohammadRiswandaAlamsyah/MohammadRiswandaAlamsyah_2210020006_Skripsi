<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Data Penginputan Disposisi Surat</h1>

<!-- Tombol-tombol atas -->
<div class="mb-3">
        <?php if(session()->get('role') != 'Pegawai'): ?>
        <a href="/penginputan_disposisi_surat/create" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
        <?php endif; ?>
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
            <th>Surat Dari</th>
            <th>Tanggal Surat</th>
            <th>Diterima Tanggal</th>
            <th>Nomor Surat</th>
            <th>Perihal</th>
            <th>Tanggal Disposisi</th>
            <th>No. Urut Penerimaan</th>
            <th>File Surat</th>
            <th>Diarahkan Kepada</th>
            <th>Isi DIsposisi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($penginputan_disposisi_surat as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['pengirim'] ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_surat'])) ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_diterima'])) ?></td>
            <td><?= $row['nomor_surat'] ?></td>
            <td><?= $row['perihal'] ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_disposisi'])) ?></td>
            <td><?= $row['no_urut_penerimaan'] ?></td>
            <td>
                <a href="<?= base_url($row['file_surat']) ?>" target="_blank">
                    <img src="<?= base_url($row['qr_code']) ?>" width="80">
                    <br>
                    Klik untuk membuka file
                </a>
            </td>
            <td><?= $row['ditujukan_ke'] ?></td>
            <td><?= $row['instruksi'] ?></td>
            <td>
                <?php if(session()->get('role') != 'Pegawai'): ?>
                <a href="/penginputan_disposisi_surat/edit/<?= $row['id_disposisi'] ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Ubah
                </a>

                <form action="/penginputan_disposisi_surat/delete/<?= $row['id_disposisi'] ?>" method="post" style="display: inline;">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus Data Ini ?');">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
                <?php endif; ?>
                <a href="/penginputan_disposisi_surat/print/<?= $row['id_disposisi'] ?>" 
                    class="btn btn-sm btn-info" target="_blank">
                        <i class="fa fa-print"></i> Cetak
                </a>
            </td>
            
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection(); ?>
