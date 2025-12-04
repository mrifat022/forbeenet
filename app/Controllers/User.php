<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->findAll()
        ];
        return view('user/index', $data);
    }

    public function find($id)
    {
        $users = $this->userModel->find($id);
        if ($users) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $users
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
            'full_name' => 'required',
            'telp' => 'required',
            'email' => 'required|valid_email',
            'username' => 'required',
            'password' => 'required|min_length[6]',
            'role' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Hash password before saving
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        log_message('info', 'Inserting data (password hashed)');

        $this->db->table('users')->insert($data);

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
        $users = $this->userModel->find($id);
        if (is_object($users)) {
            $data = [
                'title' => 'Form Ubah Data User',
                'users' => $users,
            ];
            return view('user/edit', $data);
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
            $id = $this->request->getPost('user_id');
            log_message('info', 'Using ID from POST: ' . $id);
        }

        if (!$id) {
            log_message('error', 'No user_id provided');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID user tidak ditemukan'
            ]);
        }

        $data = $this->request->getPost();
        log_message('info', 'POST data: ' . json_encode($data));

        unset($data['_method']);
        unset($data['user_id']); // Remove ID from data to prevent update issues

        // Only hash password if provided
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            log_message('info', 'Password updated and hashed');
        } else {
            unset($data['password']); // Don't update password if not provided
            log_message('info', 'Password not changed');
        }

        log_message('info', 'Updating user_id: ' . $id);

        $this->db->table('users')->where(['user_id' => $id])->update($data);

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
            $user_id = $this->request->getVar('user_id');
            log_message('info', 'Deleting user_id: ' . $user_id);

            if (!$user_id) {
                log_message('error', 'No user_id provided');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID user tidak ditemukan'
                ]);
            }

            $this->db->table('users')->where(['user_id' => $user_id])->delete();
            if ($this->db->affectedRows() > 0) {
                log_message('info', 'Delete successful');
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data User Berhasil Dihapus'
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
