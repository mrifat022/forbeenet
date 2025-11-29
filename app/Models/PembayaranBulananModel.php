<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranBulananModel extends Model
{
    protected $table = 'pembayaran_bulanan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $returnType = 'object';
    protected $allowedFields = ['pelanggan_id', 'bulan', 'tahun', 'status_bayar'];

    public function getPembayaranBulanan($bulan, $tahun)
    {
        return $this->select('pembayaran_bulanan.*, pelanggan.nama_pelanggan, pelanggan.harga, pelanggan.ppoe, pelanggan.no_hp, paket.nama_paket')
            ->join('pelanggan', 'pelanggan.pelanggan_id = pembayaran_bulanan.pelanggan_id')
            ->join('paket', 'paket.paket_id = pelanggan.id_paket')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->findAll();
    }
}
