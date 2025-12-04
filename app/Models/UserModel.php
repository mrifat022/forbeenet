<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'user_id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['full_name', 'telp', 'email', 'username', 'password', 'role', 'status'];

    public function getUser($user_id = false)
    {
        if ($user_id == false) {
            return $this->findAll();
        }
        return $this->where(['user_id' => $user_id])->first();
    }
}
