<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table         = 'tagihan';
    protected $primaryKey    = 'tagihan_id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['nama_tagihan', 'provider', 'nominal', 'status'];

    public function getTagihan($tagihan_id = false)
    {
        if ($tagihan_id == false) {
            return $this->findAll();
        }
        return $this->where(['tagihan_id' => $tagihan_id])->first();
    }
}
