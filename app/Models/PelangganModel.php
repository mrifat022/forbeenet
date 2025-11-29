<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table         = 'pelanggan';
    protected $primaryKey    = 'pelanggan_id';
    protected $returnType    = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_pelanggan', 'id_paket', 'harga', 'ppoe', 'no_hp', 'status', 'status_bayar'];

    /**
     * Get all pelanggan with paket info
     * @return object[]
     */
    public function getAll()
    {
        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('pelanggan');
        return $builder
            ->select('pelanggan.*, paket.nama_paket')
            ->join('paket', 'paket_id = pelanggan.id_paket')
            ->get()
            ->getResult();
    }

    /**
     * Get pelanggan by date with active status
     * @param int $bulan
     * @param int $tahun
     * @return object[]
     */
    public function getPelangganByDate($bulan, $tahun)
    {
        $date = sprintf('%d-%02d-01', $tahun, $bulan);

        /** @var \CodeIgniter\Database\BaseBuilder $builder */
        $builder = $this->db->table('pelanggan');
        return $builder
            ->select('pelanggan.*, paket.nama_paket')
            ->join('paket', 'paket_id = pelanggan.id_paket')
            ->where('DATE(pelanggan.created_at) <=', 'LAST_DAY("' . $date . '")', false)
            ->where('pelanggan.status', 1)
            ->get()
            ->getResult();
    }
}
