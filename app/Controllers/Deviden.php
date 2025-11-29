<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DevidenModel;

class Deviden extends BaseController
{
    protected $devidenModel;
    protected $db;

    public function __construct()
    {
        $this->devidenModel = new DevidenModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        // Reset status deviden yang sudah lewat bulan
        $this->resetStatusDeviden();

        $data = [
            'title' => 'Data Deviden',
            'deviden' => $this->devidenModel->findAll()
        ];
        return view('deviden/index', $data);
    }

    private function resetStatusDeviden()
    {
        // Get current month and year
        $currentMonth = date('n');
        $currentYear = date('Y');

        // Get all deviden with status = 0 (Terbayar)
        $devidenTerbayar = $this->db->table('deviden')
            ->where('status', 0)
            ->get()
            ->getResult();

        foreach ($devidenTerbayar as $deviden) {
            // Check if there's a payment for this deviden in current month
            $payment = $this->db->table('pengeluaran')
                ->where('deviden_id', $deviden->deviden_id)
                ->where('MONTH(tanggal)', $currentMonth)
                ->where('YEAR(tanggal)', $currentYear)
                ->get()
                ->getRow();

            // If no payment in current month, reset status to Belum Terbayar (1)
            if (!$payment) {
                $this->db->table('deviden')
                    ->where('deviden_id', $deviden->deviden_id)
                    ->update(['status' => 1]);
                log_message('info', 'Reset status deviden_id: ' . $deviden->deviden_id . ' to Belum Terbayar');
            }
        }
    }

    public function find($id)
    {
        $deviden = $this->devidenModel->find($id);
        if ($deviden) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $deviden
            ]);
        }
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }

    public function save()
    {
        log_message('info', 'Save method called');

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        // Validation
        $rules = [
            'tanggal' => 'required|valid_date[Y-m-d]',
            'nama_investor' => 'required',
            'no_mou' => 'required',
            'nominal_invest' => 'required|numeric',
            'nilai_deviden' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Set default status to Belum Terbayar (1)
        if (!isset($data['status'])) {
            $data['status'] = 1;
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        log_message('info', 'Inserting data: ' . json_encode($data));

        $this->db->table('deviden')->insert($data);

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
        $deviden = $this->devidenModel->find($id);
        if (is_object($deviden)) {
            $data = [
                'title' => 'Form Ubah Data Deviden',
                'deviden' => $deviden,
            ];
            return view('deviden/edit', $data);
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
            $id = $this->request->getPost('deviden_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No deviden_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID deviden tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['deviden_id']); // Remove ID from data to prevent update issues

        log_message('info', 'Updating deviden_id: ' . $id);
        log_message('info', 'Update data: ' . json_encode($data));

        $this->db->table('deviden')->where(['deviden_id' => $id])->update($data);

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
            $deviden_id = $this->request->getVar('deviden_id');
            log_message('info', 'Deleting deviden_id: ' . $deviden_id);

            if (!$deviden_id) {
                log_message('error', 'No deviden_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID deviden tidak ditemukan'
                ]);
            }

            $this->db->table('deviden')->where(['deviden_id' => $deviden_id])->delete();
            if ($this->db->affectedRows() > 0) {
                log_message('info', 'Delete successful');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data Deviden Berhasil Dihapus'
                ]);
            }

            log_message('error', 'Delete failed - no rows affected');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data'
            ]);
        } else {
            log_message('error', 'Not an AJAX request');
            exit('404 Not Found');
        }
    }
}
