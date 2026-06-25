<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailKegiatanModel extends Model
{
    protected $table            = 'detailkegiatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['kegiatan_id', 'dokumentasi_id', 'pelaksana', 'lokasi'];
}
