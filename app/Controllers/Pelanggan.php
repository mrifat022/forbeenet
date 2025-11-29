<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use App\Models\PaketModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;
    protected $paketModel;
    protected $db;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
        $this->paketModel = new PaketModel();
        $this->db = \Config\Database::connect();
        helper('currency');
    }

    public function index()
    {
        $data = [
            'title' => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->getAll(),
            'paket' => $this->paketModel->findAll()
        ];
        return view('pelanggan/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Form Tambah Data Pelanggan',
            'paket' => $this->paketModel->findAll(),
        ];

        return view('pelanggan/create', $data);
    }

    public function find($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if ($pelanggan) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $pelanggan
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
            'nama_pelanggan' => 'required',
            'id_paket' => 'required',
            'harga' => 'required',
            'no_hp' => 'required'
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

        $this->db->table('pelanggan')->insert($data);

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
        $pelanggan = $this->pelangganModel->find($id);
        if (is_object($pelanggan)) {
            $data = [
                'title' => 'Form Ubah Data Pelanggan',
                'pelanggan' => $pelanggan,
            ];
            $data['paket'] = $this->paketModel->findAll();
            return view('pelanggan/edit', $data);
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
            $id = $this->request->getPost('pelanggan_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No pelanggan_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID pelanggan tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['pelanggan_id']); // Remove ID from data to prevent update issues

        log_message('info', 'Updating pelanggan_id: ' . $id);
        log_message('info', 'Update data: ' . json_encode($data));

        $this->db->table('pelanggan')->where(['pelanggan_id' => $id])->update($data);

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
            $pelanggan_id = $this->request->getVar('pelanggan_id');
            log_message('info', 'Deleting pelanggan_id: ' . $pelanggan_id);

            if (!$pelanggan_id) {
                log_message('error', 'No pelanggan_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID pelanggan tidak ditemukan'
                ]);
            }

            $this->db->table('pelanggan')->where(['pelanggan_id' => $pelanggan_id])->delete();

            if ($this->db->affectedRows() > 0) {
                log_message('info', 'Delete successful');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data Pelanggan Berhasil Dihapus'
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
