<?php
echo $this->extend('template');
echo $this->section('content');
?>

<h1>Laporan</h1>

<!-- Tabel data -->
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Laporan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Laporan Penginputan Surat Masuk</td>
            <td>
                <a href="/surat_masuk/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Penginputan Disposisi Surat</td>
            <td>
                <a href="/penginputan_disposisi_surat" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Penyampaian Hasil Disposisi Surat</td>
            <td>
                <a href="/penyampaian_hasil_disposisi_surat/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Disposisi Per Pejabat</td>
            <td>
                <a href="/disposisi_per_pejabat/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Kategori</td>
            <td>
                <a href="/kategori/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Arsip Surat</td>
            <td>
                <a href="/arsip_surat/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Monitoring Hasil Disposisi Surat</td>
            <td>
                <a href="/monitoring_hasil_disposisi_surat/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
        <tr>
            <td>Laporan Ringkasan Kinerja Pnegelolaan Surat</td>
            <td>
                <a href="/rkp/print" target="_blank" class="btn btn-info btn-sm">
                    <i class="fa fa-print"></i> Cetak Data
                </a>
            </td>
        </tr>
    </tbody>
</table>

<?= $this->endSection(); ?>
