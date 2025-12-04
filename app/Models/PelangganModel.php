<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table         = 'pelanggan';
    protected $primaryKey    = 'pelanggan_id';
    protected $returnType    = 'object';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pelanggan_id',
        'nama_pelanggan',
        'id_paket',
        'harga',
        'no_hp',
        'alamat',
        'latitude',
        'longitude',
        'status',
        'status_bayar',
        'mikrotik_id',
        'pppoe_user',
        'pppoe_password',
        'model_koneksi'
    ];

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
            ->join('paket', 'paket.paket_id = pelanggan.id_paket')
            ->orderBy('pelanggan.pelanggan_id', 'DESC')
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
            ->join('paket', 'paket.paket_id = pelanggan.id_paket')
            ->where('DATE(pelanggan.created_at) <=', 'LAST_DAY("' . $date . '")', false)
            ->where('pelanggan.status', 1)
            ->get()
            ->getResult();
    }
}
