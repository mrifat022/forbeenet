<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = "users";
    protected $primaryKey = "user_id";
    protected $returnType = "object";
    protected $useTimestamps = true;
    protected $allowedFields = ['username', 'password', 'full_name', 'telp', 'email', 'role', 'status'];

    //--------------------------------------------------------------------

}
