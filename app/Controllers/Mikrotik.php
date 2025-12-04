<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MikrotikModel;
use App\Libraries\MikrotikAPI;

class Mikrotik extends BaseController
{
    protected $mikrotikModel;

    public function __construct()
    {
        $this->mikrotikModel = new MikrotikModel();
    }

    public function index()
    {
        $servers = $this->mikrotikModel->findAll();

        $data = [
            'title' => 'Manajemen Mikrotik',
            'servers' => $servers
        ];
        return view('mikrotik/index', $data);
    }

    /**
     * Save new server
     */
    public function save()
    {
        // Log untuk debugging
        log_message('debug', 'Mikrotik save called');
        log_message('debug', 'Is AJAX: ' . ($this->request->isAJAX() ? 'yes' : 'no'));
        log_message('debug', 'POST data: ' . json_encode($this->request->getPost()));

        $rules = [
            'nama_server' => 'required|min_length[3]|max_length[100]',
            'host' => 'required|valid_ip',
            'port' => 'required|integer',
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'nama_server' => $this->request->getPost('nama_server'),
            'host' => $this->request->getPost('host'),
            'port' => $this->request->getPost('port'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'status' => 'nonaktif'
        ];

        if ($this->mikrotikModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Server berhasil ditambahkan'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal menyimpan data'
        ]);
    }

    /**
     * Find server by ID
     */
    public function find($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $server = $this->mikrotikModel->getServerById($id);

        if ($server) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $server
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }

    /**
     * Update server
     */
    public function update($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $rules = [
            'nama_server' => 'required|min_length[3]|max_length[100]',
            'host' => 'required|valid_ip',
            'port' => 'required|integer',
            'username' => 'required|min_length[3]|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'nama_server' => $this->request->getPost('nama_server'),
            'host' => $this->request->getPost('host'),
            'port' => $this->request->getPost('port'),
            'username' => $this->request->getPost('username')
        ];

        // Update password only if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        if ($this->mikrotikModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Server berhasil diupdate'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal mengupdate data'
        ]);
    }

    /**
     * Delete server
     */
    public function delete()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $id = $this->request->getPost('mikrotik_id');

        if ($this->mikrotikModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Server berhasil dihapus'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal menghapus data'
        ]);
    }

    /**
     * Test connection to Mikrotik server
     */
    public function testConnection()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $id = $this->request->getPost('mikrotik_id');
        $server = $this->mikrotikModel->getServerById($id);

        if (!$server) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server tidak ditemukan'
            ]);
        }

        // DIAGNOSTIC: Test basic connectivity first
        $diagnostics = $this->runDiagnostics($server['host'], $server['port']);

        if (!$diagnostics['port_open']) {
            $this->mikrotikModel->setStatus($id, 'nonaktif');
            return $this->response->setJSON([
                'success' => false,
                'message' => '<strong>Koneksi Gagal - Port Tidak Dapat Dijangkau</strong><br><br>' .
                    '<strong>Detail Diagnostic:</strong><br>' .
                    '🖥️ Host: ' . $server['host'] . '<br>' .
                    '🔌 Port: ' . $server['port'] . '<br>' .
                    '📡 Ping: ' . ($diagnostics['ping_ok'] ? '✅ Online' : '❌ Offline') . '<br>' .
                    '🔓 Port: ' . ($diagnostics['port_open'] ? '✅ Open' : '❌ Closed/Filtered') . '<br>' .
                    '⏱️ Response: ' . $diagnostics['response_time'] . '<br><br>' .
                    '<strong>Kemungkinan Penyebab:</strong><br>' .
                    ($diagnostics['ping_ok'] ?
                        '• API Service tidak aktif di Mikrotik<br>' .
                        '• Port salah (default: 8728)<br>' .
                        '• Firewall Mikrotik blok koneksi<br><br>' .
                        '<strong>Solusi:</strong><br>' .
                        '1. Login Mikrotik, aktifkan API:<br>' .
                        '   <code>/ip service set api disabled=no port=8728</code><br>' .
                        '2. Cek firewall allow port ' . $server['port'] :
                        '• Mikrotik offline/mati<br>' .
                        '• IP address salah<br>' .
                        '• Network terputus<br>' .
                        '• Firewall/ISP blok koneksi<br><br>' .
                        '<strong>Solusi:</strong><br>' .
                        '1. Ping mikrotik: <code>ping ' . $server['host'] . '</code><br>' .
                        '2. Cek mikrotik nyala dan terkoneksi<br>' .
                        '3. Cek IP address benar'),
                'diagnostics' => $diagnostics
            ]);
        }

        // Test API connection
        $api = new MikrotikAPI(
            $server['host'],
            $server['port'],
            $server['username'],
            $server['password_decrypted']
        );

        if ($api->testConnection()) {
            // Update status and last connection
            $this->mikrotikModel->updateLastConnection($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => '✅ <strong>Koneksi Berhasil!</strong><br><br>' .
                    'Server: ' . $server['nama_server'] . '<br>' .
                    'Host: ' . $server['host'] . ':' . $server['port'] . '<br>' .
                    'Status: Aktif dan terhubung<br>' .
                    'Response Time: ' . $diagnostics['response_time'],
                'diagnostics' => $diagnostics
            ]);
        }

        // Set status to nonaktif
        $this->mikrotikModel->setStatus($id, 'nonaktif');

        return $this->response->setJSON([
            'success' => false,
            'message' => '<strong>Koneksi Gagal - Authentication Error</strong><br><br>' .
                '🖥️ Host: ' . $server['host'] . ':' . $server['port'] . '<br>' .
                '📡 Port Status: ✅ Open<br>' .
                '🔐 Login: ❌ Failed<br><br>' .
                '<strong>Error:</strong> ' . $api->getError() . '<br><br>' .
                '<strong>Kemungkinan Penyebab:</strong><br>' .
                '• Username atau password salah<br>' .
                '• User tidak punya akses API<br>' .
                '• API service tidak support encryption/plain<br><br>' .
                '<strong>Solusi:</strong><br>' .
                '1. Cek username/password di Mikrotik<br>' .
                '2. Pastikan user punya permission: api,write,read',
            'diagnostics' => $diagnostics
        ]);
    }

    /**
     * Run network diagnostics
     */
    private function runDiagnostics($host, $port)
    {
        $startTime = microtime(true);
        $diagnostics = [
            'ping_ok' => false,
            'port_open' => false,
            'response_time' => 'N/A',
            'error' => null
        ];

        // Test 1: Ping/Socket test
        $socket = @fsockopen($host, $port, $errno, $errstr, 5);
        $responseTime = round((microtime(true) - $startTime) * 1000, 2);

        if ($socket) {
            $diagnostics['ping_ok'] = true;
            $diagnostics['port_open'] = true;
            $diagnostics['response_time'] = $responseTime . ' ms';
            fclose($socket);
        } else {
            $diagnostics['error'] = "$errstr (Code: $errno)";
            $diagnostics['response_time'] = 'Timeout > 5000 ms';

            // Test if host is reachable at all (try ICMP via exec if allowed)
            if (function_exists('exec')) {
                $pingCmd = stripos(PHP_OS, 'WIN') === 0 ?
                    "ping -n 1 -w 1000 $host" :
                    "ping -c 1 -W 1 $host";

                @exec($pingCmd, $output, $returnVar);
                $diagnostics['ping_ok'] = ($returnVar === 0);
            }
        }

        return $diagnostics;
    }

    /**
     * Get server info
     */
    public function getServerInfo($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $server = $this->mikrotikModel->getServerById($id);

        if (!$server) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server tidak ditemukan'
            ]);
        }

        $api = new MikrotikAPI(
            $server['host'],
            $server['port'],
            $server['username'],
            $server['password_decrypted']
        );

        if (!$api->connect()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal terhubung: ' . $api->getError()
            ]);
        }

        $resource = $api->getResource();
        $identity = $api->getIdentity();
        $interfaces = $api->getInterfaces();
        $api->disconnect();

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'resource' => $resource,
                'identity' => $identity,
                'interfaces' => $interfaces
            ]
        ]);
    }
    public function detail($id)
    {
        $server = $this->mikrotikModel->getServerById($id);

        if (!$server) {
            return redirect()->to('/mikrotik')->with('error', 'Server tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Server Mikrotik',
            'server' => $server
        ];

        return view('mikrotik/detail_mikrotik', $data);
    }
}
