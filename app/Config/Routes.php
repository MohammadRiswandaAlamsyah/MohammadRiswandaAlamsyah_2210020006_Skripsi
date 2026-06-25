<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'UserSistem::index');
$routes->get('/home', 'Home::index');

//for kegiatan
$routes->get('/kegiatan', 'Kegiatan::index');
//add is get and post
$routes->get('/kegiatan/create', 'Kegiatan::create'); //show add data forrm
$routes->post('/kegiatan/store', 'Kegiatan::store'); //add data process
//change data from kegiatan
$routes->get('/kegiatan/edit/(:num)', 'Kegiatan::edit/$1'); //show edit form 
$routes->post('/kegiatan/update/(:num)', 'Kegiatan::update/$1'); //edit form process
//delete data from kegiatan
$routes->delete('/kegiatan/delete/(:num)', 'Kegiatan::delete/$1'); //delete edit form 
// print laporan kegiatan
$routes->get('/kegiatan/print', 'Kegiatan::print');

//for dokumentasi
$routes->get('/dokumentasi', 'Dokumentasi::index');
//add is get and post
$routes->get('/dokumentasi/create', 'Dokumentasi::create'); //show add data forrm
$routes->post('/dokumentasi/store', 'Dokumentasi::store'); //add data process
//change data from dokumentasi
$routes->get('/dokumentasi/edit/(:num)', 'Dokumentasi::edit/$1'); //show edit form 
$routes->post('/dokumentasi/update/(:num)', 'Dokumentasi::update/$1'); //edit form process
//delete data from dokumentasi
$routes->delete('/dokumentasi/delete/(:num)', 'Dokumentasi::delete/$1'); //delete edit form 
// print laporan dokumentasi
$routes->get('/dokumentasi/print', 'Dokumentasi::print');

//for detailkegiatan
$routes->get('/detailkegiatan', 'DetailKegiatan::index');
//add is get and post
$routes->get('/detailkegiatan/create', 'DetailKegiatan::create'); //show add data forrm
$routes->post('/detailkegiatan/store', 'DetailKegiatan::store'); //add data process
//change data from detailkegiatan
$routes->get('/detailkegiatan/edit/(:num)', 'DetailKegiatan::edit/$1'); //show edit form 
$routes->post('/detailkegiatan/update/(:num)', 'DetailKegiatan::update/$1'); //edit form process
//delete data from detailkegiatan
$routes->delete('/detailkegiatan/delete/(:num)', 'DetailKegiatan::delete/$1'); //delete edit form 
// print laporan detailkegiatan
$routes->get('/detailkegiatan/print', 'DetailKegiatan::print');

//for sasaran
$routes->get('/sasaran', 'Sasaran::index');
//add is get and post
$routes->get('/sasaran/create', 'Sasaran::create'); //show add data forrm
$routes->post('/sasaran/store', 'Sasaran::store'); //add data process
//change data from sasaran
$routes->get('/sasaran/edit/(:num)', 'Sasaran::edit/$1'); //show edit form 
$routes->post('/sasaran/update/(:num)', 'Sasaran::update/$1'); //edit form process
//delete data from sasaran
$routes->delete('/sasaran/delete/(:num)', 'Sasaran::delete/$1'); //delete edit form 
// print laporan sasaran
$routes->get('/sasaran/print', 'Sasaran::print');

//for ulasan
$routes->get('/ulasan', 'Ulasan::index');
//add is get and post
$routes->get('/ulasan/create', 'Ulasan::create'); //show add data forrm
$routes->post('/ulasan/store', 'Ulasan::store'); //add data process
//change data from ulasan
$routes->get('/ulasan/edit/(:num)', 'Ulasan::edit/$1'); //show edit form 
$routes->post('/ulasan/update/(:num)', 'Ulasan::update/$1'); //edit form process
//delete data from ulasan
$routes->delete('/ulasan/delete/(:num)', 'Ulasan::delete/$1'); //delete edit form 
// print laporan ulasan
$routes->get('/ulasan/print', 'Ulasan::print');

$routes->get('/laporan', 'Laporan::index');

//for surat masuk
$routes->get('/surat_masuk', 'SuratMasuk::index');
//add is get and post
$routes->get('/surat_masuk/create', 'SuratMasuk::create'); //show add data forrm
$routes->post('/surat_masuk/store', 'SuratMasuk::store'); //add data process
//change data from kegiatan
$routes->get('/surat_masuk/edit/(:num)', 'SuratMasuk::edit/$1'); //show edit form 
$routes->post('/surat_masuk/update/(:num)', 'SuratMasuk::update/$1'); //edit form process
//delete data from kegiatan
$routes->delete('/surat_masuk/delete/(:num)', 'SuratMasuk::delete/$1'); //delete edit form 
// print laporan kegiatan
$routes->get('/surat_masuk/print', 'SuratMasuk::print');

//for penginputan disposisi surat
$routes->get('/penginputan_disposisi_surat', 'PenginputanDisposisiSurat::index');
//add is get and post
$routes->get('/penginputan_disposisi_surat/create', 'PenginputanDisposisiSurat::create'); //show add data forrm
$routes->post('/penginputan_disposisi_surat/store', 'PenginputanDisposisiSurat::store'); //add data process
//change data from penginputan disposisi surat
$routes->get('/penginputan_disposisi_surat/edit/(:num)', 'PenginputanDisposisiSurat::edit/$1'); //show edit form 
$routes->post('/penginputan_disposisi_surat/update/(:num)', 'PenginputanDisposisiSurat::update/$1'); //edit form process
//delete data from penginputan disposisi surat
$routes->delete('/penginputan_disposisi_surat/delete/(:num)', 'PenginputanDisposisiSurat::delete/$1'); //delete edit form 
// print laporan penginputan disposisi surat
$routes->get('/penginputan_disposisi_surat/print/(:num)', 'PenginputanDisposisiSurat::print/$1');

//for data penyampaian hasil disposisi surat
$routes->get('/penyampaian_hasil_disposisi_surat', 'PenyampaianHasilDisposisiSurat::index');
//add is get and post
$routes->get('/penyampaian_hasil_disposisi_surat/create', 'PenyampaianHasilDisposisiSurat::create'); //show add data forrm
$routes->post('/penyampaian_hasil_disposisi_surat/store', 'PenyampaianHasilDisposisiSurat::store'); //add data process
//change data from data penyampaian hasil disposisi surat
$routes->get('/penyampaian_hasil_disposisi_surat/edit/(:num)', 'PenyampaianHasilDisposisiSurat::edit/$1'); //show edit form 
$routes->post('/penyampaian_hasil_disposisi_surat/update/(:num)', 'PenyampaianHasilDisposisiSurat::update/$1'); //edit form process
//delete data from data penyampaian hasil disposisi surat
$routes->delete('/penyampaian_hasil_disposisi_surat/delete/(:num)', 'PenyampaianHasilDisposisiSurat::delete/$1'); //delete edit form 
// print laporan data penyampaian hasil disposisi surat
$routes->get('/penyampaian_hasil_disposisi_surat/print', 'PenyampaianHasilDisposisiSurat::print');

//for data disposisi per pejabat
$routes->get('/disposisi_per_pejabat', 'DisposisiPerPejabat::index');
//add is get and post
$routes->get('/disposisi_per_pejabat/create', 'DisposisiPerPejabat::create'); //show add data forrm
$routes->post('/disposisi_per_pejabat/store', 'DisposisiPerPejabat::store'); //add data process
//change data from data disposisi per pejabat
$routes->get('/disposisi_per_pejabat/edit/(:num)', 'DisposisiPerPejabat::edit/$1'); //show edit form 
$routes->post('/disposisi_per_pejabat/update/(:num)', 'DisposisiPerPejabat::update/$1'); //edit form process
//delete data from data disposisi per pejabat
$routes->delete('/disposisi_per_pejabat/delete/(:num)', 'DisposisiPerPejabat::delete/$1'); //delete edit form 
// print laporan data disposisi per pejabat
$routes->get('/disposisi_per_pejabat/print', 'DisposisiPerPejabat::print');

//for data arsip surat
$routes->get('/arsip_surat', 'ArsipSurat::index');
//add is get and post
$routes->get('/arsip_surat/create', 'ArsipSurat::create'); //show add data forrm
$routes->post('/arsip_surat/store', 'ArsipSurat::store'); //add data process
//change data from data arsip surat
$routes->get('/arsip_surat/edit/(:num)', 'ArsipSurat::edit/$1'); //show edit form 
$routes->post('/arsip_surat/update/(:num)', 'ArsipSurat::update/$1'); //edit form process
//delete data from data arsip surat
$routes->delete('/arsip_surat/delete/(:num)', 'ArsipSurat::delete/$1'); //delete edit form 
// print laporan data arsip surat
$routes->get('/arsip_surat/print', 'ArsipSurat::print');

//for kategori
$routes->get('/kategori', 'Kategori::index');
//add is get and post
$routes->get('/kategori/create', 'Kategori::create'); //show add data forrm
$routes->post('/kategori/store', 'Kategori::store'); //add data process
//change data from kategori
$routes->get('/kategori/edit/(:num)', 'Kategori::edit/$1'); //show edit form 
$routes->post('/kategori/update/(:num)', 'Kategori::update/$1'); //edit form process
//delete data from kategori
$routes->delete('/kategori/delete/(:num)', 'Kategori::delete/$1'); //delete edit form 
// print laporan kategori
$routes->get('/kategori/print', 'Kategori::print');

//for monitoring hasil disposisi surat
$routes->get('/monitoring_hasil_disposisi_surat', 'MonitoringHasilDisposisiSurat::index');
//add is get and post
$routes->get('/monitoring_hasil_disposisi_surat/create', 'MonitoringHasilDisposisiSurat::create'); //show add data forrm
$routes->post('/monitoring_hasil_disposisi_surat/store', 'MonitoringHasilDisposisiSurat::store'); //add data process
//change data from monitoring hasil disposisi surat
$routes->get('/monitoring_hasil_disposisi_surat/edit/(:num)', 'MonitoringHasilDisposisiSurat::edit/$1'); //show edit form 
$routes->post('/monitoring_hasil_disposisi_surat/update/(:num)', 'MonitoringHasilDisposisiSurat::update/$1'); //edit form process
//delete data from monitoring hasil disposisi surat
$routes->delete('/monitoring_hasil_disposisi_surat/delete/(:num)', 'MonitoringHasilDisposisiSurat::delete/$1'); //delete edit form 
// print laporan monitoring hasil disposisi surat
$routes->get('/monitoring_hasil_disposisi_surat/print', 'MonitoringHasilDisposisiSurat::print');

//for rkp
$routes->get('rkp', 'RKP::index');
//add is get and post
$routes->get('rkp/create', 'RKP::create'); //show add data forrm
$routes->post('rkp/store', 'RKP::store'); //add data process
//change data from rkp
$routes->get('rkp/edit/(:num)', 'RKP::edit/$1'); //show edit form 
$routes->post('rkp/update/(:num)', 'RKP::update/$1'); //edit form process
//delete data from rkp
$routes->delete('rkp/delete/(:num)', 'RKP::delete/$1'); //delete edit form 
// print laporan rkp
$routes->get('rkp/print', 'RKP::print');

$routes->get('/login', 'UserSistem::index');
$routes->post('/login/auth', 'UserSistem::auth');
$routes->get('/logout', 'UserSistem::logout');
