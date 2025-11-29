<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemasukanModel;
use App\Models\PelangganModel;
use Config\Database;

class Pemasukan extends BaseController
{
    protected $pemasukanModel;
    protected $pelangganModel;
    protected $pembayaranBulananModel;
    protected $bulan_indonesia = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    protected $db;

    public function __construct()
    {
        $this->pemasukanModel = new PemasukanModel();
        $this->pelangganModel = new PelangganModel();
        $this->pembayaranBulananModel = new \App\Models\PembayaranBulananModel();
        $this->db = Database::connect();
    }

    public function index()
    {
        // Set timezone to WIB
        date_default_timezone_set('Asia/Jakarta');

        // Get current month and year if not specified
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Get all customers who were created before or in the selected month/year
        $pelanggan = $this->pelangganModel->getPelangganByDate($bulan, $tahun);

        // Get existing payments for selected month
        $existingPayments = $this->pembayaranBulananModel->getPembayaranBulanan($bulan, $tahun);

        // Create temporary payment records for display only
        $displayPayments = [];
        foreach ($pelanggan as $p) {
            $found = false;
            foreach ($existingPayments as $ep) {
                if ($ep->pelanggan_id == $p->pelanggan_id) {
                    $displayPayments[] = $ep;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                // Create temporary record for display
                $temp = (object)[
                    'pelanggan_id' => $p->pelanggan_id,
                    'nama_pelanggan' => $p->nama_pelanggan,
                    'nama_paket' => $p->nama_paket,
                    'harga' => $p->harga,
                    'ppoe' => $p->ppoe,
                    'no_hp' => $p->no_hp,
                    'status_bayar' => 0
                ];
                $displayPayments[] = $temp;
            }
        }

        // Calculate statistics
        $jumlah_pelanggan = count($displayPayments);
        $pembayaran_lunas = 0;
        $pembayaran_terhutang = 0;

        foreach ($displayPayments as $payment) {
            if ($payment->status_bayar == 1) {
                $pembayaran_lunas += $payment->harga;
            } else {
                $pembayaran_terhutang += $payment->harga;
            }
        }

        $data = [
            'title' => 'Data Pemasukan',
            'pemasukan' => $this->pemasukanModel->where('kategori', 3)->findAll(),
            'pembayaran' => $displayPayments,
            'bulan_selected' => $bulan,
            'tahun_selected' => $tahun,
            'jumlah_pelanggan' => $jumlah_pelanggan,
            'pembayaran_lunas' => $pembayaran_lunas,
            'pembayaran_terhutang' => $pembayaran_terhutang
        ];
        return view('pemasukan/index', $data);
    }

    public function create()
    {
        // session();
        $data = [
            'title' => 'Form Tambah Data Pemasukan',
        ];

        return view('pemasukan/create', $data);
    }

    public function createHutang()
    {
        // session();
        $data = [
            'title' => 'Form Tambah Data Pemasukan',
        ];

        return view('pemasukan/create_hutang', $data);
    }

    public function save()
    {
        $data = $this->request->getPost();

        $this->db->table('pemasukan')->insert($data);

        if ($this->db->affectedRows() > 0) {
            return redirect()->to(site_url('pemasukan'))->with('success', 'Data berhasil ditambahkan.');
        }
    }

    public function find($id = null)
    {
        if ($id === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID tidak ditemukan'
            ]);
        }

        $data = $this->pelangganModel->find($id);

        if ($data) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }

    public function edit($id = null)
    {
        if ($id === null) {
            return redirect()->to(site_url('pemasukan'))
                ->with('error', 'ID tidak ditemukan');
        }

        $pemasukan = $this->pemasukanModel->find($id);

        if (is_object($pemasukan)) {
            $data = [
                'title' => 'Form Ubah Data Pemasukan',
                'pemasukan' => $pemasukan,
            ];
            return view('pemasukan/edit', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function update($pemasukan_id = null)
    {
        if ($pemasukan_id === null) {
            return redirect()->to(site_url('pemasukan'))
                ->with('error', 'ID tidak ditemukan');
        }

        $data = $this->request->getPost();
        unset($data['_method']);

        $this->db->table('pemasukan')->where(['pemasukan_id' => $pemasukan_id])->update($data);

        if ($this->db->affectedRows() >= 0) {
            return redirect()->to(site_url('pemasukan'))->with('updated', 'Data berhasil diubah.');
        }

        return redirect()->to(site_url('pemasukan'))->with('error', 'Gagal mengubah data.');
    }

    public function updatePaymentStatus()
    {
        if ($this->request->isAJAX()) {
            $bulan_indonesia = [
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

            date_default_timezone_set('Asia/Jakarta');

            $pelanggan_id = $this->request->getPost('pelanggan_id');
            $status = $this->request->getPost('status');
            $bulan = $this->request->getPost('bulan');
            $tahun = $this->request->getPost('tahun');

            // Get pelanggan data
            $pelanggan = $this->pelangganModel->find($pelanggan_id);

            // Check if payment record already exists
            $existing_payment = $this->pembayaranBulananModel
                ->where('pelanggan_id', $pelanggan_id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            if ($status === 'lunas') {
                // Update or create payment record
                $payment_data = [
                    'pelanggan_id' => $pelanggan_id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'status_bayar' => 1
                ];

                if ($existing_payment) {
                    $this->pembayaranBulananModel->update($existing_payment->id, $payment_data);
                } else {
                    $this->pembayaranBulananModel->insert($payment_data);
                }

                // Insert into pemasukan table
                $data = [
                    'tanggal' => date('Y-m-d'),
                    'sumber_dana' => 'Pelanggan',
                    'nominal' => $pelanggan->harga,
                    'keterangan' => "Pembayaran bulanan dari {$pelanggan->nama_pelanggan} bulan " .
                        $bulan_indonesia[$bulan] . " " . $tahun,
                    'kategori' => '1',
                    'pelanggan_id' => $pelanggan_id
                ];

                $this->pemasukanModel->insert($data);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diperbarui dan data pemasukan telah ditambahkan',
                    'csrf_token' => csrf_hash()
                ]);
            } else {
                // Delete payment record if exists
                if ($existing_payment) {
                    $this->pembayaranBulananModel->delete($existing_payment->id);
                }

                // Delete from pemasukan table
                $this->pemasukanModel->where([
                    'pelanggan_id' => $pelanggan_id,
                    'kategori' => '1',
                    'tanggal' => date('Y-m-d')
                ])->delete();

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Status pembayaran berhasil diperbarui dan data pemasukan telah dihapus',
                    'csrf_token' => csrf_hash()
                ]);
            }
        }
        return $this->response->setJSON(['success' => false]);
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $pemasukan_id = $this->request->getVar('pemasukan_id');

            $this->db->table('pemasukan')->where(['pemasukan_id' => $pemasukan_id])->delete();
            $result = [
                'success' => 'Data Pemasukan Berhasil Dihapus'
            ];
            echo json_encode($result);
        } else {
            exit('404 Not Found');
        }
    }
}
