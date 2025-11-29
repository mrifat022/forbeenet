<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HutangModel;

class Hutang extends BaseController
{
    protected $hutangModel;
    protected $db;

    public function __construct()
    {
        $this->hutangModel = new HutangModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        $data = [
            'title' => 'Data Hutang',
            'hutang' => $this->hutangModel->findAll()
        ];
        return view('hutang/index', $data);
    }

    public function find($id)
    {
        $hutang = $this->hutangModel->find($id);
        if ($hutang) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $hutang
            ]);
        }
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }

    public function getData($hutang_id)
    {
        $data = $this->db->table('hutang')
            ->where('hutang_id', $hutang_id)
            ->get()
            ->getRow();

        return $this->response->setJSON($data);
    }

    public function save()
    {
        log_message('info', 'Save method called');

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        // Validation
        $rules = [
            'tanggal' => 'required|valid_date[Y-m-d]',
            'nama_hutang' => 'required',
            'penerimaan' => 'required|numeric',
            'angsuran' => 'required|numeric',
            'tenor' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Sisa sama dengan total_hutang pada awal input
        if (isset($data['total_hutang'])) {
            $data['sisa'] = $data['total_hutang'];
        }

        // Set default status as 'Belum Lunas'
        $data['status'] = 'Belum Lunas';

        log_message('info', 'Inserting data: ' . json_encode($data));

        $this->db->table('hutang')->insert($data);

        if ($this->db->affectedRows() > 0) {
            log_message('info', 'Insert successful');
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Data berhasil ditambahkan'
            ]);
        }

        log_message('error', 'Insert failed');
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal menambahkan data'
        ]);
    }

    public function edit($id = null)
    {
        $hutang = $this->hutangModel->find($id);
        if (is_object($hutang)) {
            $data = [
                'title' => 'Form Ubah Data Hutang',
                'hutang' => $hutang,
            ];
            return view('hutang/edit', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function update($id = null)
    {
        log_message('info', 'Update method called');
        log_message('info', 'ID parameter: ' . $id);

        // Fallback for update routing issue
        if ($id === 'update' || $id === null) {
            $id = $this->request->getPost('hutang_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No hutang_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID hutang tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['hutang_id']); // Remove ID from data to prevent update issues

        // Don't recalculate - total_hutang is input from form
        // Only update sisa if total_hutang changed and no payments made yet
        if (isset($data['total_hutang'])) {
            $currentHutang = $this->db->table('hutang')->where('hutang_id', $id)->get()->getRow();
            if ($currentHutang) {
                // Only reset sisa if it equals total_hutang (no payments made yet)
                if ($currentHutang->sisa == $currentHutang->total_hutang) {
                    $data['sisa'] = $data['total_hutang'];
                }
            }
        }

        log_message('info', 'Updating hutang_id: ' . $id);
        log_message('info', 'Update data: ' . json_encode($data));

        $this->db->table('hutang')->where(['hutang_id' => $id])->update($data);

        if ($this->db->affectedRows() >= 0) { // Changed from > 0 to >= 0 to account for no changes
            log_message('info', 'Update successful');
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Data berhasil diupdate'
            ]);
        }

        log_message('error', 'Update failed');
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal mengupdate data'
        ]);
    }

    public function delete()
    {
        log_message('info', 'Delete method called');

        if ($this->request->isAJAX() || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest') {
            $hutang_id = $this->request->getVar('hutang_id');
            log_message('info', 'Deleting hutang_id: ' . $hutang_id);

            if (!$hutang_id) {
                log_message('error', 'No hutang_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID hutang tidak ditemukan'
                ]);
            }

            // Get hutang data first to check conditions
            $hutang = $this->db->table('hutang')
                ->where('hutang_id', $hutang_id)
                ->get()
                ->getRow();

            if (!$hutang) {
                log_message('error', 'Hutang not found');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data hutang tidak ditemukan'
                ]);
            }

            // Check if data can be deleted
            // Condition 1: Total Hutang == Sisa (belum ada pembayaran)
            // Condition 2: Sisa == 0 AND status == 'Lunas' (sudah lunas)
            $canDelete = false;

            if ($hutang->total_hutang == $hutang->sisa && $hutang->sisa > 0) {
                // Belum ada pembayaran dan total hutang masih ada, bisa dihapus
                $canDelete = true;
                log_message('info', 'Delete allowed: Total Hutang equals Sisa (belum ada pembayaran)');
            } elseif ($hutang->sisa == 0 && $hutang->status == 'Lunas') {
                // Sudah lunas, bisa dihapus
                $canDelete = true;
                log_message('info', 'Delete allowed: Sisa is 0 and status is Lunas');
            } else {
                // Ada pembayaran tapi belum lunas, tidak bisa dihapus
                log_message('warning', 'Delete not allowed: Hutang masih berjalan (Total: ' . $hutang->total_hutang . ', Sisa: ' . $hutang->sisa . ', Status: ' . $hutang->status . ')');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data Hutang Masih Berjalan Tidak Bisa dihapus'
                ]);
            }

            // If conditions met, proceed with delete
            if ($canDelete) {
                $this->db->table('hutang')->where(['hutang_id' => $hutang_id])->delete();
                if ($this->db->affectedRows() > 0) {
                    log_message('info', 'Delete successful');
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Data Hutang Berhasil Dihapus'
                    ]);
                }

                log_message('error', 'Delete failed - no rows affected');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghapus data'
                ]);
            }
        } else {
            log_message('error', 'Not an AJAX request');
            exit('404 Not Found');
        }
    }
}
