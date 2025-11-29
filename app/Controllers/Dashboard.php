<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        // Get user data from session
        $user_id = session('user_id');
        $user = null;

        if ($user_id) {
            $user = $this->db->table('users')
                ->where('user_id', $user_id)
                ->get()
                ->getRow();
        }

        // Get filter from query string or default to current month/year
        $bulan = $this->request->getGet('bulan') ?? date('n'); // 1-12
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Count total pelanggan (tidak difilter bulan/tahun)
        $totalPelanggan = $this->db->table('pelanggan')
            ->countAllResults();

        // Count total pemasukan for the filtered month/year
        $totalPemasukan = $this->db->table('pemasukan')
            ->selectSum('nominal')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getRow()
            ->nominal ?? 0;

        // Count total pengeluaran for the filtered month/year
        $totalPengeluaran = $this->db->table('pengeluaran')
            ->selectSum('total_harga')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getRow()
            ->total_harga ?? 0;

        // Count total tagihan (nominal dari tagihan yang Belum Terbayar)
        $totalTagihan = $this->db->table('tagihan')
            ->selectSum('nominal')
            ->where('status', 1) // 1 = Belum Terbayar
            ->get()
            ->getRow()
            ->nominal ?? 0;

        // Count total hutang yang masih berjalan (sisa dari status != Lunas)
        $totalHutang = $this->db->table('hutang')
            ->selectSum('sisa')
            // ->where('status !=', 'Lunas')
            ->get()
            ->getRow()
            ->sisa ?? 0;

        // Calculate profit (pemasukan - pengeluaran)
        $profit = $totalPemasukan - $totalPengeluaran;

        // Count new pelanggan this month
        $newPelanggan = $this->db->table('pelanggan')
            ->where('MONTH(created_at)', $bulan)
            ->where('YEAR(created_at)', $tahun)
            ->countAllResults();

        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'total_pelanggan' => $totalPelanggan,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'total_tagihan' => $totalTagihan,
            'total_hutang' => $totalHutang,
            'profit' => $profit,
            'new_pelanggan' => $newPelanggan
        ];
        return view('dashboard/index', $data);
    }
}
