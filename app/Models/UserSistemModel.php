<?php

namespace App\Models;

use CodeIgniter\Model;

class UserSistemModel extends Model
{
    protected $table            = 'user_sistem';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'password','email', 'role', 'jabatan'];
}
