<?php

namespace App\Models;

use CodeIgniter\Model;

class MikrotikModel extends Model
{
    protected $table = 'mikrotik';
    protected $primaryKey = 'mikrotik_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nama_server',
        'host',
        'port',
        'username',
        'password',
        'status',
        'terakhir_koneksi'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_server' => 'required|min_length[3]|max_length[100]',
        'host' => 'required|valid_ip',
        'port' => 'required|integer',
        'username' => 'required|min_length[3]|max_length[50]',
        'password' => 'required'
    ];

    protected $validationMessages = [
        'nama_server' => [
            'required' => 'Nama server harus diisi',
            'min_length' => 'Nama server minimal 3 karakter',
            'max_length' => 'Nama server maksimal 100 karakter'
        ],
        'host' => [
            'required' => 'Host harus diisi',
            'valid_ip' => 'Host harus berupa IP address yang valid'
        ],
        'port' => [
            'required' => 'Port harus diisi',
            'integer' => 'Port harus berupa angka'
        ],
        'username' => [
            'required' => 'Username harus diisi',
            'min_length' => 'Username minimal 3 karakter',
            'max_length' => 'Username maksimal 50 karakter'
        ],
        'password' => [
            'required' => 'Password harus diisi'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['encryptPassword'];
    protected $beforeUpdate = ['encryptPassword'];

    /**
     * Encrypt password before saving
     */
    protected function encryptPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $encrypter = \Config\Services::encrypter();
            $data['data']['password'] = base64_encode($encrypter->encrypt($data['data']['password']));
        }
        return $data;
    }

    /**
     * Decrypt password after retrieving
     */
    public function decryptPassword($encryptedPassword)
    {
        try {
            $encrypter = \Config\Services::encrypter();
            return $encrypter->decrypt(base64_decode($encryptedPassword));
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get all servers with decrypted passwords
     */
    public function getAllServers()
    {
        $servers = $this->findAll();
        foreach ($servers as &$server) {
            $server['password_decrypted'] = $this->decryptPassword($server['password']);
        }
        return $servers;
    }

    /**
     * Get server by ID with decrypted password
     */
    public function getServerById($id)
    {
        $server = $this->find($id);
        if ($server) {
            $server['password_decrypted'] = $this->decryptPassword($server['password']);
        }
        return $server;
    }

    /**
     * Update last connection time
     */
    public function updateLastConnection($id)
    {
        return $this->update($id, [
            'terakhir_koneksi' => date('Y-m-d H:i:s'),
            'status' => 'aktif'
        ]);
    }

    /**
     * Set server status
     */
    public function setStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }
}
