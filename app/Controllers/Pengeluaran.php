<?php

namespace App\Controllers;

use App\Models\PengeluaranModel;

class Pengeluaran extends BaseController
{
    protected $pengeluaranModel;
    protected $db;

    public function __construct()
    {
        $this->pengeluaranModel = new PengeluaranModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        // Get filter from query string or default to current month/year
        $bulan = $this->request->getGet('bulan') ?? date('n'); // 1-12
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Build query with date filter
        $builder = $this->db->table('pengeluaran')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'DESC');
        $query   = $builder->get()->getResult();

        // Calculate total pengeluaran for the filtered month
        $totalPengeluaran = $this->db->table('pengeluaran')
            ->selectSum('total_harga')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getRow()
            ->total_harga ?? 0;

        // Get hutang data with angsuran
        $hutangData = $this->db->table('hutang')
            ->select('hutang_id, nama_hutang, angsuran')
            ->get()
            ->getResult();

        // Get tagihan data with nominal and provider
        $tagihanData = $this->db->table('tagihan')
            ->select('tagihan_id, nama_tagihan, provider, nominal')
            ->get()
            ->getResult();

        // Get deviden data with nilai_deviden and nama_investor
        $devidenData = $this->db->table('deviden')
            ->select('deviden_id, nama_investor, nilai_deviden, status')
            ->get()
            ->getResult();

        $data = [
            'title' => 'Data Pengeluaran',
            'pengeluaran' => $query,
            'hutang' => $hutangData,
            'tagihan' => $tagihanData,
            'deviden' => $devidenData,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'total_pengeluaran' => $totalPengeluaran
        ];
        return view('pengeluaran/index', $data);
    }

    public function getData($pengeluaran_id)
    {
        $data = $this->db->table('pengeluaran')
            ->where('pengeluaran_id', $pengeluaran_id)
            ->get()
            ->getRow();

        // If jenis is Hutang, find the hutang_id based on nama_pengeluaran
        if ($data && $data->jenis_pengeluaran === 'Hutang') {
            $hutang = $this->db->table('hutang')
                ->where('nama_hutang', $data->nama_pengeluaran)
                ->get()
                ->getRow();

            if ($hutang) {
                $data->hutang_id = $hutang->hutang_id;
                $data->angsuran = $hutang->angsuran;
            }
        }

        // If jenis is Tagihan, find the tagihan_id based on nama_pengeluaran
        if ($data && $data->jenis_pengeluaran === 'Tagihan') {
            $tagihan = $this->db->table('tagihan')
                ->select('tagihan_id, nama_tagihan, provider, nominal')
                ->where('nama_tagihan', $data->nama_pengeluaran)
                ->orWhere('CONCAT(nama_tagihan, " ", provider)', $data->nama_pengeluaran)
                ->get()
                ->getRow();

            if ($tagihan) {
                $data->tagihan_id = $tagihan->tagihan_id;
                $data->nominal = $tagihan->nominal;
                $data->provider = $tagihan->provider;
            }
        }

        // If jenis is Deviden, find the deviden_id based on nama_pengeluaran
        if ($data && $data->jenis_pengeluaran === 'Deviden') {
            $deviden = $this->db->table('deviden')
                ->select('deviden_id, nama_investor, nilai_deviden')
                ->where('CONCAT("Deviden ", nama_investor)', $data->nama_pengeluaran)
                ->get()
                ->getRow();

            if ($deviden) {
                $data->deviden_id = $deviden->deviden_id;
                $data->nilai_deviden = $deviden->nilai_deviden;
                $data->nama_investor = $deviden->nama_investor;
            }
        }

        return $this->response->setJSON($data);
    }
    public function save()
    {
        // Log untuk debugging
        log_message('info', 'Save method called');
        log_message('info', 'POST data: ' . json_encode($this->request->getPost()));

        $validation = \Config\Services::validation();

        $validation->setRules([
            'tanggal' => 'required',
            'jenis_pengeluaran' => 'required',
            'harga_satuan' => 'required|numeric',
            'qty' => 'required|numeric',
            'satuan' => 'required',
            'total_harga' => 'required|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            log_message('error', 'Validation failed: ' . json_encode($validation->getErrors()));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ]);
        }

        $jenis_pengeluaran = $this->request->getPost('jenis_pengeluaran');
        $nama_pengeluaran = '';
        $hutang_id = null;
        $tagihan_id = null;
        $deviden_id = null;

        // If jenis is Tagihan, validate if already paid this month
        if ($jenis_pengeluaran === 'Tagihan') {
            $tagihan_id_check = $this->request->getPost('tagihan_id');
            if ($tagihan_id_check) {
                $tanggal_transaksi = $this->request->getPost('tanggal');
                $bulan_transaksi = date('n', strtotime($tanggal_transaksi));
                $tahun_transaksi = date('Y', strtotime($tanggal_transaksi));

                // Check if there's already a payment for this tagihan in the same month
                $existingPayment = $this->db->table('pengeluaran')
                    ->where('tagihan_id', $tagihan_id_check)
                    ->where('MONTH(tanggal)', $bulan_transaksi)
                    ->where('YEAR(tanggal)', $tahun_transaksi)
                    ->get()
                    ->getRow();

                if ($existingPayment) {
                    // Get tagihan data for message
                    $tagihan = $this->db->table('tagihan')
                        ->where('tagihan_id', $tagihan_id_check)
                        ->get()
                        ->getRow();

                    $nama_tagihan = $tagihan ? $tagihan->nama_tagihan . ' ' . $tagihan->provider : 'Tagihan';
                    $nama_bulan = [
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

                    log_message('warning', 'Tagihan sudah terbayar: ' . $nama_tagihan . ' bulan ' . $nama_bulan[$bulan_transaksi] . ' ' . $tahun_transaksi);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Tagihan ' . $nama_tagihan . ' Bulan ' . $nama_bulan[$bulan_transaksi] . ' ' . $tahun_transaksi . ' Telah Terbayar'
                    ]);
                }
            }
        }

        // If jenis is Hutang, get nama_hutang from hutang table
        if ($jenis_pengeluaran === 'Hutang') {
            $hutang_id = $this->request->getPost('hutang_id');
            if ($hutang_id) {
                $hutang = $this->db->table('hutang')
                    ->where('hutang_id', $hutang_id)
                    ->get()
                    ->getRow();
                $nama_pengeluaran = $hutang ? $hutang->nama_hutang : '';
            }
        } elseif ($jenis_pengeluaran === 'Tagihan') {
            $tagihan_id = $this->request->getPost('tagihan_id');
            if ($tagihan_id) {
                $tagihan = $this->db->table('tagihan')
                    ->where('tagihan_id', $tagihan_id)
                    ->get()
                    ->getRow();
                // Gabungkan nama_tagihan dan provider
                $nama_pengeluaran = $tagihan ? $tagihan->nama_tagihan . ' ' . $tagihan->provider : '';
            }
        } elseif ($jenis_pengeluaran === 'Deviden') {
            $deviden_id = $this->request->getPost('deviden_id');
            if ($deviden_id) {
                $deviden = $this->db->table('deviden')
                    ->select('nama_investor')
                    ->where('deviden_id', $deviden_id)
                    ->get()
                    ->getRow();
                // Format: Deviden [Nama Investor]
                $nama_pengeluaran = $deviden ? 'Deviden ' . $deviden->nama_investor : '';
            }
        } else {
            $nama_pengeluaran = $this->request->getPost('nama_pengeluaran');
        }
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'nama_pengeluaran' => $nama_pengeluaran,
            'jenis_pengeluaran' => $jenis_pengeluaran,
            'hutang_id' => $hutang_id,
            'tagihan_id' => $tagihan_id,
            'deviden_id' => $deviden_id,
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'qty' => $this->request->getPost('qty'),
            'satuan' => $this->request->getPost('satuan'),
            'total_harga' => $this->request->getPost('total_harga')
        ];

        log_message('info', 'Data to insert: ' . json_encode($data));

        try {
            $this->db->transStart(); // Start transaction

            $this->db->table('pengeluaran')->insert($data);

            if ($this->db->affectedRows() > 0) {
                // If jenis is Tagihan, update tagihan status to Lunas (0)
                if ($jenis_pengeluaran === 'Tagihan' && $tagihan_id) {
                    $this->db->table('tagihan')
                        ->where('tagihan_id', $tagihan_id)
                        ->update(['status' => 0]);
                    log_message('info', 'Updated tagihan status to Lunas for tagihan_id: ' . $tagihan_id);
                }

                // If jenis is Deviden, update deviden status to Terbayar (0)
                if ($jenis_pengeluaran === 'Deviden' && $deviden_id) {
                    $this->db->table('deviden')
                        ->where('deviden_id', $deviden_id)
                        ->update(['status' => 0]);
                    log_message('info', 'Updated deviden status to Terbayar for deviden_id: ' . $deviden_id);
                }

                // If jenis is Hutang, update hutang table
                if ($jenis_pengeluaran === 'Hutang' && $hutang_id) {
                    $total_harga = (float)$this->request->getPost('total_harga');
                    $qty = (int)$this->request->getPost('qty');

                    // Get current hutang data
                    $hutang = $this->db->table('hutang')
                        ->where('hutang_id', $hutang_id)
                        ->get()
                        ->getRow();

                    if ($hutang) {
                        // Update sisa and tenor
                        $new_sisa = $hutang->sisa - $total_harga;
                        $new_tenor = $hutang->tenor - $qty;

                        // Ensure sisa doesn't go negative
                        if ($new_sisa < 0) $new_sisa = 0;
                        if ($new_tenor < 0) $new_tenor = 0;

                        // Determine status
                        $status = ($new_sisa <= 0) ? 'Lunas' : 'Belum Lunas';

                        $this->db->table('hutang')
                            ->where('hutang_id', $hutang_id)
                            ->update([
                                'sisa' => $new_sisa,
                                'tenor' => $new_tenor,
                                'status' => $status
                            ]);

                        log_message('info', 'Updated hutang: sisa=' . $new_sisa . ', tenor=' . $new_tenor . ', status=' . $status);
                    }
                }

                $this->db->transComplete(); // Complete transaction

                if ($this->db->transStatus() === false) {
                    log_message('error', 'Transaction failed');
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Gagal menyimpan data - transaksi gagal'
                    ]);
                }

                log_message('info', 'Data inserted successfully');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data berhasil disimpan'
                ]);
            }

            $this->db->transComplete();
            log_message('error', 'No rows affected');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan data - tidak ada baris yang terpengaruh'
            ]);
        } catch (\Exception $e) {
            $this->db->transComplete();
            log_message('error', 'Exception: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function update($pengeluaran_id = null)
    {
        // Jika $pengeluaran_id adalah 'update', ambil dari POST
        if ($pengeluaran_id === 'update' || $pengeluaran_id === null) {
            $pengeluaran_id = $this->request->getPost('pengeluaran_id');
        }

        log_message('info', 'Update method called for ID: ' . $pengeluaran_id);
        log_message('info', 'POST data: ' . json_encode($this->request->getPost()));

        $jenis_pengeluaran = $this->request->getPost('jenis_pengeluaran');
        $nama_pengeluaran = '';
        $hutang_id = null;
        $tagihan_id = null;
        $deviden_id = null;

        // If jenis is Hutang, validate if status is already Lunas
        if ($jenis_pengeluaran === 'Hutang') {
            $hutang_id_check = $this->request->getPost('hutang_id');
            if ($hutang_id_check) {
                // Check if hutang status is Lunas
                $hutang = $this->db->table('hutang')
                    ->where('hutang_id', $hutang_id_check)
                    ->get()
                    ->getRow();

                if ($hutang && $hutang->status === 'Lunas') {
                    log_message('warning', 'Hutang sudah lunas: ' . $hutang->nama_hutang);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Tagihan ' . $hutang->nama_hutang . ' Telah Lunas'
                    ]);
                }
            }
        }

        // If jenis is Tagihan, validate if already paid this month (excluding current record)
        if ($jenis_pengeluaran === 'Tagihan') {
            $tagihan_id_check = $this->request->getPost('tagihan_id');
            if ($tagihan_id_check) {
                $tanggal_transaksi = $this->request->getPost('tanggal');
                $bulan_transaksi = date('n', strtotime($tanggal_transaksi));
                $tahun_transaksi = date('Y', strtotime($tanggal_transaksi));

                // Check if there's already a payment for this tagihan in the same month (excluding current record)
                $existingPayment = $this->db->table('pengeluaran')
                    ->where('tagihan_id', $tagihan_id_check)
                    ->where('pengeluaran_id !=', $pengeluaran_id)
                    ->where('MONTH(tanggal)', $bulan_transaksi)
                    ->where('YEAR(tanggal)', $tahun_transaksi)
                    ->get()
                    ->getRow();

                if ($existingPayment) {
                    // Get tagihan data for message
                    $tagihan = $this->db->table('tagihan')
                        ->where('tagihan_id', $tagihan_id_check)
                        ->get()
                        ->getRow();

                    $nama_tagihan = $tagihan ? $tagihan->nama_tagihan . ' ' . $tagihan->provider : 'Tagihan';
                    $nama_bulan = [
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

                    log_message('warning', 'Tagihan sudah terbayar: ' . $nama_tagihan . ' bulan ' . $nama_bulan[$bulan_transaksi] . ' ' . $tahun_transaksi);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Tagihan ' . $nama_tagihan . ' Bulan ' . $nama_bulan[$bulan_transaksi] . ' ' . $tahun_transaksi . ' Telah Terbayar'
                    ]);
                }
            }
        }

        // If jenis is Hutang, get nama_hutang from hutang table
        if ($jenis_pengeluaran === 'Hutang') {
            $hutang_id = $this->request->getPost('hutang_id');
            if ($hutang_id) {
                $hutang = $this->db->table('hutang')
                    ->where('hutang_id', $hutang_id)
                    ->get()
                    ->getRow();
                $nama_pengeluaran = $hutang ? $hutang->nama_hutang : '';
            }
        } elseif ($jenis_pengeluaran === 'Tagihan') {
            $tagihan_id = $this->request->getPost('tagihan_id');
            if ($tagihan_id) {
                $tagihan = $this->db->table('tagihan')
                    ->where('tagihan_id', $tagihan_id)
                    ->get()
                    ->getRow();
                // Gabungkan nama_tagihan dan provider
                $nama_pengeluaran = $tagihan ? $tagihan->nama_tagihan . ' ' . $tagihan->provider : '';
            }
        } elseif ($jenis_pengeluaran === 'Deviden') {
            $deviden_id = $this->request->getPost('deviden_id');
            if ($deviden_id) {
                $deviden = $this->db->table('deviden')
                    ->select('nama_investor')
                    ->where('deviden_id', $deviden_id)
                    ->get()
                    ->getRow();
                $nama_pengeluaran = $deviden ? 'Deviden ' . $deviden->nama_investor : '';
            }
        } else {
            $nama_pengeluaran = $this->request->getPost('nama_pengeluaran');
        }

        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'nama_pengeluaran' => $nama_pengeluaran,
            'jenis_pengeluaran' => $jenis_pengeluaran,
            'hutang_id' => $hutang_id,
            'tagihan_id' => $tagihan_id,
            'deviden_id' => $deviden_id,
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'qty' => $this->request->getPost('qty'),
            'satuan' => $this->request->getPost('satuan'),
            'total_harga' => $this->request->getPost('total_harga')
        ];

        log_message('info', 'Data to update: ' . json_encode($data));

        try {
            $this->db->table('pengeluaran')
                ->where(['pengeluaran_id' => $pengeluaran_id])
                ->update($data);

            $affectedRows = $this->db->affectedRows();
            log_message('info', 'Affected rows: ' . $affectedRows);

            if ($affectedRows >= 0) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data berhasil diupdate'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengupdate data'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Update exception: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function delete()
    {
        log_message('info', 'Delete method called');
        log_message('info', 'Is AJAX: ' . ($this->request->isAJAX() ? 'yes' : 'no'));

        if ($this->request->isAJAX()) {
            $pengeluaran_id = $this->request->getVar('pengeluaran_id');
            log_message('info', 'Deleting ID: ' . $pengeluaran_id);

            try {
                $this->db->transStart(); // Start transaction

                // Get pengeluaran data before delete
                $pengeluaran = $this->db->table('pengeluaran')
                    ->where('pengeluaran_id', $pengeluaran_id)
                    ->get()
                    ->getRow();

                if (!$pengeluaran) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Data tidak ditemukan'
                    ]);
                }

                // If jenis is Tagihan, reset tagihan status to Belum Terbayar (1)
                if ($pengeluaran->jenis_pengeluaran === 'Tagihan' && $pengeluaran->tagihan_id) {
                    // Check if there are other payments for this tagihan in the same month
                    $otherPayments = $this->db->table('pengeluaran')
                        ->where('tagihan_id', $pengeluaran->tagihan_id)
                        ->where('pengeluaran_id !=', $pengeluaran_id)
                        ->where('MONTH(tanggal)', date('n', strtotime($pengeluaran->tanggal)))
                        ->where('YEAR(tanggal)', date('Y', strtotime($pengeluaran->tanggal)))
                        ->get()
                        ->getResult();

                    // If no other payments in same month, reset status to Belum Terbayar
                    if (empty($otherPayments)) {
                        $this->db->table('tagihan')
                            ->where('tagihan_id', $pengeluaran->tagihan_id)
                            ->update(['status' => 1]);
                        log_message('info', 'Reset tagihan status to Belum Terbayar for tagihan_id: ' . $pengeluaran->tagihan_id);
                    }
                }

                // If jenis is Deviden, reset deviden status to Belum Terbayar (1)
                if ($pengeluaran->jenis_pengeluaran === 'Deviden' && $pengeluaran->deviden_id) {
                    // Check if there are other payments for this deviden in the same month
                    $otherPayments = $this->db->table('pengeluaran')
                        ->where('deviden_id', $pengeluaran->deviden_id)
                        ->where('pengeluaran_id !=', $pengeluaran_id)
                        ->where('MONTH(tanggal)', date('n', strtotime($pengeluaran->tanggal)))
                        ->where('YEAR(tanggal)', date('Y', strtotime($pengeluaran->tanggal)))
                        ->get()
                        ->getResult();

                    // If no other payments in same month, reset status to Belum Terbayar
                    if (empty($otherPayments)) {
                        $this->db->table('deviden')
                            ->where('deviden_id', $pengeluaran->deviden_id)
                            ->update(['status' => 1]);
                        log_message('info', 'Reset deviden status to Belum Terbayar for deviden_id: ' . $pengeluaran->deviden_id);
                    }
                }

                // If jenis is Hutang, restore hutang data
                if ($pengeluaran->jenis_pengeluaran === 'Hutang' && $pengeluaran->hutang_id) {
                    $hutang = $this->db->table('hutang')
                        ->where('hutang_id', $pengeluaran->hutang_id)
                        ->get()
                        ->getRow();

                    if ($hutang) {
                        // Restore sisa and tenor
                        $restored_sisa = $hutang->sisa + $pengeluaran->total_harga;
                        $restored_tenor = $hutang->tenor + $pengeluaran->qty;

                        // Determine status based on restored sisa
                        $status = ($restored_sisa <= 0) ? 'Lunas' : 'Belum Lunas';

                        $this->db->table('hutang')
                            ->where('hutang_id', $pengeluaran->hutang_id)
                            ->update([
                                'sisa' => $restored_sisa,
                                'tenor' => $restored_tenor,
                                'status' => $status
                            ]);

                        log_message('info', 'Restored hutang: sisa=' . $restored_sisa . ', tenor=' . $restored_tenor . ', status=' . $status);
                    }
                }

                // Delete pengeluaran
                $this->db->table('pengeluaran')
                    ->where(['pengeluaran_id' => $pengeluaran_id])
                    ->delete();

                $affectedRows = $this->db->affectedRows();
                log_message('info', 'Delete affected rows: ' . $affectedRows);

                $this->db->transComplete(); // Complete transaction

                if ($this->db->transStatus() === false) {
                    log_message('error', 'Transaction failed');
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Gagal menghapus data - transaksi gagal'
                    ]);
                }

                if ($affectedRows > 0) {
                    $result = ['success' => 'Data Pengeluaran Berhasil Dihapus'];
                } else {
                    $result = ['success' => false, 'message' => 'Data tidak ditemukan'];
                }

                return $this->response->setJSON($result);
            } catch (\Exception $e) {
                $this->db->transComplete();
                log_message('error', 'Delete exception: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ]);
            }
        } else {
            log_message('error', 'Delete request is not AJAX');
            return $this->response->setJSON([
                'success' => false,
                'message' => '404 Not Found - Request must be AJAX'
            ]);
        }
    }
}
