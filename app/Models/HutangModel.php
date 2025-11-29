<?php

namespace App\Models;

use CodeIgniter\Model;

class HutangModel extends Model
{
    protected $table         = 'hutang';
    protected $primaryKey    = 'hutang_id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['tanggal', 'nama_hutang', 'penerimaan', 'angsuran', 'tenor', 'total_hutang', 'sisa', 'status'];

    public function getHutang($hutang_id = false)
    {
        if ($hutang_id == false) {
            return $this->findAll();
        }
        return $this->where(['hutang_id' => $hutang_id])->first();
    }
}
