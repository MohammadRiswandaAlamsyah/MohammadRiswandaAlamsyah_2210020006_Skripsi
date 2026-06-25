<?php
echo $this->extend('template');
echo $this->section('content');
?>

<style>
    .hero-card{
        background: linear-gradient(135deg, #00b4db, #00008b);
        color:white;
        border-radius:15px;
    }

    .info-card{
        border-left:5px solid #00008b;
    }

    .list-group-item{
        border:none;
        padding:8px 0;
    }
</style>

<div class="card hero-card shadow border-0 mb-4">
    <div class="card-body p-4">
        <h3>
            SISTEM INFORMASI TATA KELOLA DAN MONITORING SURAT MASUK
        </h3>

        <h5>
            Dinas Pemberdayaan Perempuan, Perlindungan Anak,
            dan Keluarga Berencana Provinsi Kalimantan Selatan
        </h5>
    </div>
</div>

<?php if(!empty($notif)): ?>
<div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
    <strong>🔔 Disposisi Baru</strong><br>

    <b>Tanggal Disposisi :</b>
    <?= $notif['tanggal_disposisi'] ?><br>

    <b>Ditujukan Kepada :</b>
    <?= $notif['ditujukan_ke'] ?><br>

    <b>Instruksi :</b>
    <?= $notif['instruksi'] ?>

    <button type="button" class="close" data-dismiss="alert">
        <span>&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0 info-card mb-3">
    <div class="card-body">
        <h4 class="text-primary">
            <i class="fa fa-info-circle"></i>
            Tracking Surat
        </h4>

        <p class="text-justify">
            1. Input surat masuk: <b> Surat Masuk </b> <br>
            2. Disposisi Surat: <b> Dalam Disposisi Surat </b> <br>
            3. Penyampaian Disposisi Surat: <b> Dalam Tindak Lanjut </b> <br>
            Lalu, akan dilanjutkan dengan pengarsipan surat
        </p>
    </div>
</div>

<div class="table-responsive"> 
    <table class="table table-bordered table-striped"> 
        <thead class="thead"> 
            <tr> 
                <th>Nomor Surat</th> 
                <th>Perihal</th> 
                <th>Status Surat</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php foreach($surat_masuk as $s): ?> 
                <?php if($s['tracking_status'] == 'ARSIP SURAT') continue; ?>
                <tr> 
                    <td><?= $s['nomor_surat']; ?></td> 
                    <td><?= $s['perihal']; ?></td> 
                    <td> 
                        <?php 
                        if($s['tracking_status'] == 'PENGINPUTAN DISPOSISI SURAT'): ?> 🟢 Dalam Disposisi Surat <?php 
                        elseif($s['tracking_status'] == 'PENYAMPAIAN HASIL DISPOSISI SURAT'): ?> 🟡 Dalam Tindak Lanjut <?php 
                        elseif($s['tracking_status'] == ''): ?> 🔵 Surat Masuk <?php 
                        endif; ?> 
                    </td> 
                </tr> 
            <?php endforeach; ?> 
        </tbody> 
    </table> 
</div>

<div class="card shadow-sm border-0 info-card mb-3">
    <div class="card-body">
        <h4 class="text-primary">
            <i class="fa fa-info-circle"></i>
            SITAKDIS
        </h4>

        <p class="text-justify">
            Aplikasi yang digunakan untuk membantu proses pengelolaan
            surat masuk secara terintegrasi. Sistem ini mendukung kegiatan
            pencatatan surat masuk, disposisi surat, penyampaian hasil disposisi,
            pengarsipan surat, serta monitoring tindak lanjut surat secara
            lebih efektif dan terstruktur.
        </p>
    </div>
</div>

<div class="card shadow-sm border-0 info-card mb-3">
    <div class="card-body">

        <ul>
            <li>Mempermudah pengelolaan surat masuk.</li>
            <li>Mempercepat proses disposisi surat.</li>
            <li>Memudahkan pegawai menerima informasi disposisi.</li>
            <li>Mempermudah penyampaian hasil disposisi.</li>
            <li>Menyediakan arsip surat yang lebih rapi.</li>
            <li>Mendukung monitoring tindak lanjut surat secara real-time.</li>
            <li>Meningkatkan efisiensi dan transparansi pengelolaan surat.</li>
        </ul>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="text-primary">
            <i class="fa fa-list"></i>
            Fitur SITAKDIS
        </h4>

        <ul class="list-group">
            <li class="list-group-item">📄 Penginputan Surat Masuk</li>
            <li class="list-group-item">📨 Penginputan Disposisi Surat</li>
            <li class="list-group-item">📝 Penyampaian Hasil Disposisi Surat</li>
            <li class="list-group-item">👨‍💼 Disposisi Per Pejabat</li>
            <li class="list-group-item">🏷️ Kategori Surat</li>
            <li class="list-group-item">🗂️ Arsip Surat</li>
            <li class="list-group-item">📊 Monitoring Hasil Disposisi Surat</li>
            <li class="list-group-item">📈 Ringkasan Kinerja Pengelolaan Surat</li>
        </ul>
    </div>
</div>

<?= $this->endSection(); ?>