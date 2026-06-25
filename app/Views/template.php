<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/sip.css') ?>">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <title>SITAKDIS</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/home/sitakdis_judul.png') ?>">
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:rgb(0, 0, 139);">
        <?php if(session()->get('logged_in')): ?>
        <a class="navbar-brand" href="<?= base_url('/home') ?>">
            <img src="<?= base_url('assets/home/kalsel.png') ?>" alt="Pemerintah Provinsi Kalimantan Selatan" height="40">
            <img src="<?= base_url('assets/home/sitakdis.png') ?>" alt="Sistem Informasi Tata Kelola Disposisi Surat Masuk" height="40">
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <!-- Dropdown Penginputan -->
                <li class="nav-item dropdown">
                    <a class="nav-link"
                    href="<?= base_url('/home') ?>">
                    BERANDA
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <!-- Dropdown Penginputan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                    href="#"
                    id="penginputanDropdown"
                    role="button"
                    data-toggle="dropdown">

                    TATA KELOLA SURAT MASUK
                    </a>

                    <div class="dropdown-menu">
                        <?php if(session()->get('role') != 'Pegawai'): ?>
                        <a class="dropdown-item" href="<?= base_url('/surat_masuk') ?>">
                            PENGINPUTAN SURAT MASUK
                        </a>
                        <?php endif; ?>

                        <a class="dropdown-item" href="<?= base_url('/penginputan_disposisi_surat') ?>">
                            PENGINPUTAN DISPOSISI SURAT
                        </a>

                        <a class="dropdown-item" href="<?= base_url('/penyampaian_hasil_disposisi_surat') ?>">
                            PENYAMPAIAN HASIL DISPOSISI SURAT
                        </a>

                        <a class="dropdown-item" href="<?= base_url('/disposisi_per_pejabat') ?>">
                            DISPOSISI PER PEJABAT
                        </a>

                        <a class="dropdown-item" href="<?= base_url('/kategori') ?>">
                            KATEGORI SURAT
                        </a>

                        <a class="dropdown-item" href="<?= base_url('/arsip_surat') ?>">
                            ARSIP SURAT
                        </a>

                        <a class="dropdown-item" href="<?= base_url('/laporan') ?>">
                            LAPORAN
                        </a>
                        
                    </div>
                </li>

            </ul>

            <?php if(session()->get('role') != 'Pegawai'): ?>

        <ul class="navbar-nav">
            <li class="nav-item dropdown">

                <a class="nav-link dropdown-toggle"
                href="#"
                data-toggle="dropdown">

                    MONITORING SURAT MASUK

                </a>

                <div class="dropdown-menu">

                    <a class="dropdown-item"
                    href="<?= base_url('/monitoring_hasil_disposisi_surat') ?>">
                        MONITORING HASIL DISPOSISI SURAT
                    </a>

                    <a class="dropdown-item"
                    href="<?= base_url('/rkp') ?>">
                        RKP (RINGKASAN KINERJA PENGELOLAAN SURAT)
                    </a>

                    <a class="dropdown-item" href="<?= base_url('/laporan') ?>">
                        LAPORAN
                    </a>

                </div>

            </li>
        </ul>
        <?php endif; ?>

        <?php endif; ?>
            <!-- Menu kanan -->
            <ul class="navbar-nav ml-auto">
              <?php if (session()->get('logged_in')): ?>
                  <li class="nav-item">
                      <a class="nav-link" href="<?= base_url('/logout') ?>">
                          <i class="fa fa-sign-out"></i> Logout (<?= esc(session()->get('username')) ?>)
                      </a>
                  </li>
              <?php else: ?>
                  <li class="nav-item">
                      <a class="nav-link" href="<?= base_url('/login') ?>">
                          <i class="fa fa-sign-in"></i> Login
                      </a>
                  </li>
              <?php endif; ?>
            </ul>
        </div>
    </nav>
    

    <div class="container mt-3 content-area">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- jQuery full version -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  </body>
</html>
