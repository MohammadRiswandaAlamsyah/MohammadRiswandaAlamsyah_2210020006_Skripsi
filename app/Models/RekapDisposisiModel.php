<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapDisposisiModel extends Model
{
    protected $table            = 'rekap_disposisi';
    protected $primaryKey       = 'id_rekap';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['bulan', 'tahun', 'total_surat', 'total_disposisi', 'total_selesai'];
}
