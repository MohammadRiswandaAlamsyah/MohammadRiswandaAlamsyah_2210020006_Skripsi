<?php

namespace App\Models;

use CodeIgniter\Model;

class RKPModel extends Model
{
    protected $table            = 'rkp';
    protected $primaryKey       = 'id_rkp';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['id_disposisi', 'id_monitoring', 'catatan'];
}
