<?php

namespace App\Models;

use CodeIgniter\Model;

class DisposisiPerPejabatModel extends Model
{
    protected $table            = 'disposisi_per_pejabat';
    protected $primaryKey       = 'id_riwayat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['id_disposisi', 'id_arsip_surat', 'status'];
}
