<?php

namespace App\Models;

use CodeIgniter\Model;

class PaketModel extends Model
{
    protected $table         = 'paket';
    protected $primaryKey    = 'paket_id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['nama_paket', 'harga'];

    public function getPaket($paket_id = false)
    {
        if ($paket_id == false) {
            return $this->findAll();
        }
        return $this->where(['paket_id' => $paket_id])->first();
    }
}
