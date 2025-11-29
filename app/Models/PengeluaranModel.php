<?php

namespace App\Models;

use CodeIgniter\Model;

class PengeluaranModel extends Model
{
    protected $table         = 'pengeluaran';
    protected $primaryKey    = 'pengeluaran_id';
    protected $useTimestamps = true;
    protected $allowedFields = ['tanggal', 'nama_pengeluaran', 'jenis_pengeluaran', 'hutang_id', 'tagihan_id', 'deviden_id', 'harga_satuan', 'qty', 'satuan', 'total_harga'];

    public function getPengeluaran($pengeluaran_id = false)
    {
        if ($pengeluaran_id == false) {
            return $this->findAll();
        }
        return $this->where(['pengeluaran_id' => $pengeluaran_id])->first();
    }
    //--------------------------------------------------------------------

}
