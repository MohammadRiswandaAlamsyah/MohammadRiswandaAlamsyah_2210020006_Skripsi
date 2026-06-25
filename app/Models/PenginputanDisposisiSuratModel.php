<?php

namespace App\Models;

use CodeIgniter\Model;

class PenginputanDisposisiSuratModel extends Model
{
    protected $table            = 'penginputan_disposisi_surat';
    protected $primaryKey       = 'id_disposisi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['id_surat', 'tanggal_disposisi', 'ditujukan_ke', 'instruksi'];
}
