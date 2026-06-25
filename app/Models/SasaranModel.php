<?php

namespace App\Models;

use CodeIgniter\Model;

class SasaranModel extends Model
{
    protected $table            = 'sasaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['sasaran_kegiatan', 'capaian_kegiatan', 'kegiatan_id'];
}
