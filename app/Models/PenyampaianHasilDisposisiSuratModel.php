<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyampaianHasilDisposisiSuratModel extends Model
{
    protected $table            = 'penyampaian_hasil_disposisi_surat';
    protected $primaryKey       = 'id_hasil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['id_disposisi', 'tanggal_selesai', 'diterima'];
}
