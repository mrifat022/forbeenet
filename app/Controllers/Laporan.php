<?php

namespace App\Controllers;

use App\Controllers\BaseController;


class Laporan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        // Check if filter is applied
        $filterType = $this->request->getGet('filter_type');
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $dari_tanggal = $this->request->getGet('dari_tanggal');
        $sampai_tanggal = $this->request->getGet('sampai_tanggal');

        $showResult = false;
        $periodText = '';
        $totalPelanggan = 0;
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        $totalPenerimaanHutang = 0;
        $detailPemasukan = [];
        $detailPengeluaran = [];

        if ($filterType) {
            $showResult = true;

            if ($filterType === 'periode' && $bulan && $tahun) {
                // Filter by period
                $namaBulan = [
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember'
                ];
                $periodText = $namaBulan[$bulan] . ' ' . $tahun;

                // Query data with period filter
                $totalPelanggan = $this->db->table('pelanggan')->countAllResults();

                $totalPemasukan = $this->db->table('pemasukan')
                    ->selectSum('nominal')
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->get()->getRow()->nominal ?? 0;

                $totalPengeluaran = $this->db->table('pengeluaran')
                    ->selectSum('total_harga')
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->get()->getRow()->total_harga ?? 0;

                // Detail Pemasukan by kategori
                $detailPemasukan = $this->db->query("
                    SELECT 
                        CASE 
                            WHEN kategori = '1' THEN 'Pelanggan'
                            WHEN kategori = '2' THEN 'Piutang'
                            WHEN kategori = '3' THEN 'Investasi'
                            WHEN kategori = '4' THEN 'Lain-Lain'
                            ELSE 'Unknown'
                        END as kategori_nama,
                        SUM(nominal) as total
                    FROM pemasukan
                    WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
                    GROUP BY kategori
                ", [$bulan, $tahun])->getResult();

                // Total Penerimaan Hutang
                $totalPenerimaanHutang = $this->db->table('hutang')
                    ->selectSum('penerimaan')
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->get()->getRow()->penerimaan ?? 0;

                // Detail Pengeluaran by jenis
                $detailPengeluaran = $this->db->query("
                    SELECT 
                        jenis_pengeluaran,
                        SUM(total_harga) as total
                    FROM pengeluaran
                    WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
                    GROUP BY jenis_pengeluaran
                ", [$bulan, $tahun])->getResult();
            } elseif ($filterType === 'tanggal' && $dari_tanggal && $sampai_tanggal) {
                // Filter by date range
                $dari = date('d F Y', strtotime($dari_tanggal));
                $sampai = date('d F Y', strtotime($sampai_tanggal));
                $periodText = $dari . ' - ' . $sampai;

                // Query data with date range filter
                $totalPelanggan = $this->db->table('pelanggan')->countAllResults();

                $totalPemasukan = $this->db->table('pemasukan')
                    ->selectSum('nominal')
                    ->where('tanggal >=', $dari_tanggal)
                    ->where('tanggal <=', $sampai_tanggal)
                    ->get()->getRow()->nominal ?? 0;

                $totalPengeluaran = $this->db->table('pengeluaran')
                    ->selectSum('total_harga')
                    ->where('tanggal >=', $dari_tanggal)
                    ->where('tanggal <=', $sampai_tanggal)
                    ->get()->getRow()->total_harga ?? 0;

                // Detail Pemasukan by kategori
                $detailPemasukan = $this->db->query("
                    SELECT 
                        CASE 
                            WHEN kategori = '1' THEN 'Pelanggan'
                            WHEN kategori = '2' THEN 'Piutang'
                            WHEN kategori = '3' THEN 'Investasi'
                            WHEN kategori = '4' THEN 'Lain-Lain'
                            ELSE 'Unknown'
                        END as kategori_nama,
                        SUM(nominal) as total
                    FROM pemasukan
                    WHERE tanggal >= ? AND tanggal <= ?
                    GROUP BY kategori
                ", [$dari_tanggal, $sampai_tanggal])->getResult();

                // Total Penerimaan Hutang
                $totalPenerimaanHutang = $this->db->table('hutang')
                    ->selectSum('penerimaan')
                    ->where('tanggal >=', $dari_tanggal)
                    ->where('tanggal <=', $sampai_tanggal)
                    ->get()->getRow()->penerimaan ?? 0;

                // Detail Pengeluaran by jenis
                $detailPengeluaran = $this->db->query("
                    SELECT 
                        jenis_pengeluaran,
                        SUM(total_harga) as total
                    FROM pengeluaran
                    WHERE tanggal >= ? AND tanggal <= ?
                    GROUP BY jenis_pengeluaran
                ", [$dari_tanggal, $sampai_tanggal])->getResult();
            }
        }

        // Convert arrays to associative for easier access
        $pemasukanByKategori = [
            'Pelanggan' => 0,
            'Piutang' => 0,
            'Investasi' => 0,
            'Lain-Lain' => 0
        ];
        foreach ($detailPemasukan as $item) {
            $pemasukanByKategori[$item->kategori_nama] = $item->total;
        }

        $pengeluaranByJenis = [
            'Alat' => 0,
            'Tagihan' => 0,
            'Hutang' => 0,
            'Deviden' => 0,
            'Lain-Lain' => 0
        ];
        foreach ($detailPengeluaran as $item) {
            $pengeluaranByJenis[$item->jenis_pengeluaran] = $item->total;
        }

        $data = [
            'title' => 'Data Laporan',
            'showResult' => $showResult,
            'periodText' => $periodText,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'dari_tanggal' => $dari_tanggal,
            'sampai_tanggal' => $sampai_tanggal,
            'filter_type' => $filterType,
            'total_pelanggan' => $totalPelanggan,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'pemasukan_by_kategori' => $pemasukanByKategori,
            'pengeluaran_by_jenis' => $pengeluaranByJenis,
            'total_penerimaan_hutang' => $totalPenerimaanHutang
        ];
        return view('laporan/index', $data);
    }
}
