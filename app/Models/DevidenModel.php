<?php

namespace App\Models;

use CodeIgniter\Model;

class DevidenModel extends Model
{
    protected $table         = 'deviden';
    protected $primaryKey    = 'deviden_id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['tanggal', 'nama_investor', 'no_mou', 'nominal_invest', 'nilai_deviden', 'status'];

    public function getDeviden($deviden_id = false)
    {
        if ($deviden_id == false) {
            return $this->findAll();
        }
        return $this->where(['deviden_id' => $deviden_id])->first();
    }
}
