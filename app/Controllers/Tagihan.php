<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Tagihan extends BaseController
{
    protected $tagihanModel;
    protected $db;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        // Reset status tagihan yang sudah lewat bulan
        $this->resetStatusTagihan();

        $data = [
            'title' => 'Data Tagihan Provider',
            'tagihan' => $this->tagihanModel->findAll()
        ];
        return view('tagihan/index', $data);
    }

    private function resetStatusTagihan()
    {
        // Get current month and year
        $currentMonth = date('n');
        $currentYear = date('Y');

        // Get all tagihan with status = 0 (Terbayar)
        $tagihanTerbayar = $this->db->table('tagihan')
            ->where('status', 0)
            ->get()
            ->getResult();

        foreach ($tagihanTerbayar as $tagihan) {
            // Check if there's a payment for this tagihan in current month
            $payment = $this->db->table('pengeluaran')
                ->where('tagihan_id', $tagihan->tagihan_id)
                ->where('MONTH(tanggal)', $currentMonth)
                ->where('YEAR(tanggal)', $currentYear)
                ->get()
                ->getRow();

            // If no payment in current month, reset status to Belum Terbayar (1)
            if (!$payment) {
                $this->db->table('tagihan')
                    ->where('tagihan_id', $tagihan->tagihan_id)
                    ->update(['status' => 1]);
                log_message('info', 'Reset status tagihan_id: ' . $tagihan->tagihan_id . ' to Belum Terbayar');
            }
        }
    }

    public function find($id)
    {
        $tagihan = $this->tagihanModel->find($id);
        if ($tagihan) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $tagihan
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
            'nama_tagihan' => 'required',
            'provider' => 'required',
            'nominal' => 'required|numeric',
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

        $this->db->table('tagihan')->insert($data);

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
        $tagihan = $this->tagihanModel->find($id);
        if (is_object($tagihan)) {
            $data = [
                'title' => 'Form Ubah Data Tagihan',
                'tagihan' => $tagihan,
            ];
            return view('tagihan/edit', $data);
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
            $id = $this->request->getPost('tagihan_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No tagihan_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID tagihan tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['tagihan_id']); // Remove ID from data to prevent update issues

        log_message('info', 'Updating tagihan_id: ' . $id);
        log_message('info', 'Update data: ' . json_encode($data));

        $this->db->table('tagihan')->where(['tagihan_id' => $id])->update($data);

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
            $tagihan_id = $this->request->getVar('tagihan_id');
            log_message('info', 'Deleting tagihan_id: ' . $tagihan_id);

            if (!$tagihan_id) {
                log_message('error', 'No tagihan_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID tagihan tidak ditemukan'
                ]);
            }

            $this->db->table('tagihan')->where(['tagihan_id' => $tagihan_id])->delete();
            if ($this->db->affectedRows() > 0) {
                log_message('info', 'Delete successful');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data Tagihan Berhasil Dihapus'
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
