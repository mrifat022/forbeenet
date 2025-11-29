<?php

namespace App\Models;

use CodeIgniter\Model;

class PemasukanModel extends Model
{
    protected $table         = 'pemasukan';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $returnType    = 'object';
    protected $allowedFields = ['tanggal', 'sumber_dana', 'nominal', 'kategori', 'keterangan', 'pelanggan_id'];
    //--------------------------------------------------------------------

    public function getPemasukan($pemasukan_id = false)
    {
        if ($pemasukan_id == false) {
            return $this->findAll();
        }
        return $this->where('id', $pemasukan_id)->first();
    }

    // public function cari()
    // {
    //     $users = new PelangganModel();
    //     $cari = $this->request->getGet('cari');
    //     $data = $users->where('country', $cari)->findAll();
    //     return view('hasil_pencarian', compact('data'));
    // }
}
