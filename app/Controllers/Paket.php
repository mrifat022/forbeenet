<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PaketModel;

class Paket extends BaseController
{
    protected $paketModel;
    protected $db;

    public function __construct()
    {
        $this->paketModel = new PaketModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        $data = [
            'title' => 'Data Paket',
            'paket' => $this->paketModel->orderBy('harga', 'ASC')->findAll()
        ];
        return view('paket/index', $data);
    }

    public function find($id)
    {
        $paket = $this->paketModel->find($id);
        if ($paket) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $paket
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
            'nama_paket' => 'required',
            'harga' => 'required',
        ];

        if (!$this->validate($rules)) {
            log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        log_message('info', 'Inserting data: ' . json_encode($data));

        $this->db->table('paket')->insert($data);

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
        $paket = $this->paketModel->find($id);
        if (is_object($paket)) {
            $data = [
                'title' => 'Form Ubah Data Paket',
                'paket' => $paket,
            ];
            return view('paket/edit', $data);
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
            $id = $this->request->getPost('paket_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No paket_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID paket tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['paket_id']); // Remove ID from data to prevent update issues

        log_message('info', 'Updating paket_id: ' . $id);
        log_message('info', 'Update data: ' . json_encode($data));

        $this->db->table('paket')->where(['paket_id' => $id])->update($data);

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
            $paket_id = $this->request->getVar('paket_id');
            log_message('info', 'Deleting paket_id: ' . $paket_id);

            if (!$paket_id) {
                log_message('error', 'No paket_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID paket tidak ditemukan'
                ]);
            }

            $this->db->table('paket')->where(['paket_id' => $paket_id])->delete();
            if ($this->db->affectedRows() > 0) {
                log_message('info', 'Delete successful');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data Paket Berhasil Dihapus'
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
