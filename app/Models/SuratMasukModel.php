<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratMasukModel extends Model
{
    protected $table            = 'surat_masuk';
    protected $primaryKey       = 'id_surat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nomor_surat', 'tanggal_surat', 'tanggal_diterima', 'pengirim', 'perihal', 'file_surat', 'qr_code', 'no_urut_penerimaan','tracking_status'];
}
