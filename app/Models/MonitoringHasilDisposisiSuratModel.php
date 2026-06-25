<?php

namespace App\Models;

use CodeIgniter\Model;

class MonitoringHasilDisposisiSuratModel extends Model
{
    protected $table            = 'monitoring_hasil_disposisi_surat';
    protected $primaryKey       = 'id_monitoring';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['id_disposisi','id_arsip','waktu_penyelesaian'];
}
