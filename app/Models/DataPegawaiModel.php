<?php

namespace App\Models;

use CodeIgniter\Model;

class DataPegawaiModel extends Model
{
    protected $table            = 'data_pegawai';
    protected $primaryKey       = 'id_pegawai';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nip', 'nama', 'jabatan', 'bidang'];
}
