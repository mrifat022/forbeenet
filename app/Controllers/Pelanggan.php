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
        // Get Mikrotik servers
        $mikrotikServers = $this->db->table('mikrotik')
            ->where('status', 'aktif')
            ->get()
            ->getResult();

        $data = [
            'title' => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->getAll(),
            'paket' => $this->paketModel->findAll(),
            'mikrotik_servers' => $mikrotikServers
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

    /**
     * Get detail pelanggan with connection info
     */
    public function getDetail($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        // Get pelanggan with paket and mikrotik info
        $pelanggan = $this->db->table('pelanggan')
            ->select('pelanggan.*, paket.nama_paket, mikrotik.nama_server, mikrotik.host, mikrotik.port, mikrotik.username, mikrotik.password')
            ->join('paket', 'paket.paket_id = pelanggan.id_paket', 'left')
            ->join('mikrotik', 'mikrotik.mikrotik_id = pelanggan.mikrotik_id', 'left')
            ->where('pelanggan.pelanggan_id', $id)
            ->get()
            ->getRow();

        if (!$pelanggan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        // Initialize connection data
        $connectionData = [
            'status_koneksi' => 'Offline',
            'ip_address' => '-',
            'uptime' => '-',
            'mac_address' => '-',
            'profile' => '-',
            'upload' => '0 KB/s',
            'download' => '0 KB/s',
            'ping_status' => '-',
            'last_update' => date('H:i:s')
        ];

        // If pelanggan has mikrotik connection, get active connection info
        if ($pelanggan->mikrotik_id && $pelanggan->pppoe_user) {
            try {
                // Decrypt password
                $encrypter = \Config\Services::encrypter();
                $password_decrypted = $encrypter->decrypt(base64_decode($pelanggan->password));

                // Connect to Mikrotik
                $api = new \App\Libraries\MikrotikAPI(
                    $pelanggan->host,
                    $pelanggan->port,
                    $pelanggan->username,
                    $password_decrypted
                );

                if ($api->connect()) {
                    // Get active PPPoE connections
                    $query = new \RouterOS\Query('/ppp/active/print');
                    $query->where('name', $pelanggan->pppoe_user);
                    $activeConnections = $api->getClient()->query($query)->read();

                    if (!empty($activeConnections)) {
                        $connection = $activeConnections[0];
                        $connectionData['status_koneksi'] = 'Online';
                        $connectionData['ip_address'] = $connection['address'] ?? '-';
                        $connectionData['uptime'] = $connection['uptime'] ?? '-';
                        $connectionData['mac_address'] = $connection['caller-id'] ?? '-';

                        // Get interface name from PPPoE session
                        $pppoeInterface = '<pppoe-' . $pelanggan->pppoe_user . '>';

                        // Get traffic statistics using monitor-traffic
                        try {
                            // First, find the interface to get its .id or name
                            $interfaceQuery = new \RouterOS\Query('/interface/print');
                            $interfaceQuery->where('name', $pppoeInterface);
                            $interfaces = $api->getClient()->query($interfaceQuery)->read();

                            if (!empty($interfaces)) {
                                // Use monitor-traffic to get real-time rate
                                // Note: monitor-traffic requires the interface number or name
                                $monitorQuery = (new \RouterOS\Query('/interface/monitor-traffic'))
                                    ->equal('interface', $pppoeInterface)
                                    ->equal('once', '');

                                $trafficData = $api->getClient()->query($monitorQuery)->read();

                                if (!empty($trafficData)) {
                                    $traffic = $trafficData[0];

                                    // Get rx-bits-per-second and tx-bits-per-second from monitor
                                    $rx_bps = isset($traffic['rx-bits-per-second']) ? (int)$traffic['rx-bits-per-second'] : 0;
                                    $tx_bps = isset($traffic['tx-bits-per-second']) ? (int)$traffic['tx-bits-per-second'] : 0;

                                    // Convert bits to bytes
                                    $download_rate = $rx_bps / 8; // Download (RX)
                                    $upload_rate = $tx_bps / 8;   // Upload (TX)
                                } else {
                                    $download_rate = 0;
                                    $upload_rate = 0;
                                }
                            } else {
                                $download_rate = 0;
                                $upload_rate = 0;
                            }
                        } catch (\Exception $e) {
                            $download_rate = 0;
                            $upload_rate = 0;
                        }

                        // Convert to human readable format
                        $connectionData['upload'] = $this->formatBytes($upload_rate) . '/s';
                        $connectionData['download'] = $this->formatBytes($download_rate) . '/s';

                        // Ping status based on connection
                        if ($connectionData['ip_address'] != '-') {
                            $connectionData['ping_status'] = 'Connected';
                        }
                    }

                    // Get secret profile
                    $secretQuery = new \RouterOS\Query('/ppp/secret/print');
                    $secretQuery->where('name', $pelanggan->pppoe_user);
                    $secrets = $api->getClient()->query($secretQuery)->read();

                    if (!empty($secrets)) {
                        $connectionData['profile'] = $secrets[0]['profile'] ?? '-';
                    }

                    $api->disconnect();
                }
            } catch (\Exception $e) {
                log_message('error', 'Error getting connection info: ' . $e->getMessage());
            }
        }

        // Format data for response
        $data = [
            'pelanggan_id' => $pelanggan->pelanggan_id,
            'nama_pelanggan' => $pelanggan->nama_pelanggan,
            'no_hp' => $pelanggan->no_hp ?? '-',
            'paket' => $pelanggan->nama_paket . ' Mbps',
            'harga' => format_rupiah($pelanggan->harga),
            'status' => $pelanggan->status == 1 ? 'Aktif' : 'Tidak Aktif',
            'server' => $pelanggan->nama_server ?? '-',
            'tipe_koneksi' => $pelanggan->pppoe_user ? 'PPPoE' : '-',
            'pppoe_user' => $pelanggan->pppoe_user ?? '-',
            'pppoe_password' => $pelanggan->pppoe_password ?? '-',
            'status_koneksi' => $connectionData['status_koneksi'],
            'ip_address' => $connectionData['ip_address'],
            'uptime' => $connectionData['uptime'],
            'mac_address' => $connectionData['mac_address'],
            'profile' => $connectionData['profile'],
            'last_update' => $connectionData['last_update'],
            'upload' => $connectionData['upload'],
            'download' => $connectionData['download'],
            'ping_status' => $connectionData['ping_status']
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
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

        // Generate pelanggan_id dengan format: YmdHis (contoh: 251203092736)
        $data['pelanggan_id'] = date('ymdHis');
        $data['created_at'] = date('Y-m-d H:i:s');

        log_message('info', 'Inserting data with pelanggan_id: ' . $data['pelanggan_id']);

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

    /**
     * Get PPPoE secrets from Mikrotik server
     */
    public function getPPPoESecrets($mikrotik_id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        // Get Mikrotik server details
        $server = $this->db->table('mikrotik')->where('mikrotik_id', $mikrotik_id)->get()->getRow();

        if (!$server) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server tidak ditemukan'
            ]);
        }

        // Load MikrotikAPI
        $encrypter = \Config\Services::encrypter();
        $password_decrypted = $encrypter->decrypt(base64_decode($server->password));

        $api = new \App\Libraries\MikrotikAPI(
            $server->host,
            $server->port,
            $server->username,
            $password_decrypted
        );

        if (!$api->connect()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal terhubung ke server: ' . $api->getError()
            ]);
        }

        try {
            // Get PPPoE secrets using RouterOS API
            $query = new \RouterOS\Query('/ppp/secret/print');
            $secrets = $api->getClient()->query($query)->read();

            $api->disconnect();

            // Format secrets for dropdown
            $formattedSecrets = [];
            foreach ($secrets as $secret) {
                $formattedSecrets[] = [
                    'name' => $secret['name'] ?? '',
                    'password' => $secret['password'] ?? '',
                    'service' => $secret['service'] ?? 'pppoe',
                    'profile' => $secret['profile'] ?? ''
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $formattedSecrets
            ]);
        } catch (\Exception $e) {
            $api->disconnect();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get MikrotikAPI client for internal use
     */
    private function getClient()
    {
        return $this->client ?? null;
    }
}
