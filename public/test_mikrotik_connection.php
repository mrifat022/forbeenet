<?php

/**
 * Mikrotik Connection Diagnostic Tool
 * 
 * Tool untuk mendiagnosis masalah koneksi ke Mikrotik Router
 * Menampilkan hasil ping, port check, dan detail error
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load database config
$db_config = [
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'forbee_db'
];

// Connect to database
$mysqli = new mysqli($db_config['hostname'], $db_config['username'], $db_config['password'], $db_config['database']);

if ($mysqli->connect_error) {
    die("Database Connection Failed: " . $mysqli->connect_error);
}

// Fetch Mikrotik servers from database
$result = $mysqli->query("SELECT mikrotik_id, nama_server, host, port, username, password FROM mikrotik ORDER BY mikrotik_id");

$mikrotik_configs = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Simple XOR decryption (matching your MikrotikModel encryption)
        $decrypted_password = '';
        $key = 'forbeenet_secret_key';
        for ($i = 0; $i < strlen($row['password']); $i++) {
            $decrypted_password .= chr(ord($row['password'][$i]) ^ ord($key[$i % strlen($key)]));
        }

        $mikrotik_configs[] = [
            'id' => $row['mikrotik_id'],
            'name' => $row['nama_server'],
            'host' => $row['host'],
            'port' => (int)$row['port'],
            'username' => $row['username'],
            'password' => $decrypted_password
        ];
    }
}

// If no servers found, show message
if (empty($mikrotik_configs)) {
    $mikrotik_configs = [
        [
            'id' => 0,
            'name' => 'No Mikrotik Server Configured',
            'host' => '127.0.0.1',
            'port' => 8728,
            'username' => 'N/A',
            'password' => 'N/A'
        ]
    ];
}

function testPing($host)
{
    $output = [];
    $returnVar = 0;

    // Test ping (1 packet, 1 second timeout)
    $pingCmd = stripos(PHP_OS, 'WIN') === 0 ?
        "ping -n 1 -w 1000 $host" :
        "ping -c 1 -W 1 $host";

    exec($pingCmd, $output, $returnVar);

    return [
        'success' => ($returnVar === 0),
        'output' => implode("\n", $output),
        'cmd' => $pingCmd
    ];
}

function testPort($host, $port, $timeout = 5)
{
    $startTime = microtime(true);
    $socket = @fsockopen($host, $port, $errno, $errstr, $timeout);
    $responseTime = round((microtime(true) - $startTime) * 1000, 2);

    if ($socket) {
        fclose($socket);
        return [
            'success' => true,
            'message' => "Port $port terbuka",
            'response_time' => $responseTime . ' ms',
            'errno' => null,
            'errstr' => null
        ];
    }

    return [
        'success' => false,
        'message' => "Port $port tidak dapat dijangkau",
        'response_time' => 'Timeout > ' . ($timeout * 1000) . ' ms',
        'errno' => $errno,
        'errstr' => $errstr
    ];
}

function testDNS($host)
{
    $ip = gethostbyname($host);
    return [
        'success' => ($ip !== $host),
        'resolved_ip' => $ip,
        'is_ip_address' => filter_var($host, FILTER_VALIDATE_IP) !== false
    ];
}

function getSystemInfo()
{
    return [
        'php_version' => phpversion(),
        'os' => PHP_OS,
        'server_ip' => $_SERVER['SERVER_ADDR'] ?? 'Unknown',
        'client_ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
        'allow_url_fopen' => ini_get('allow_url_fopen') ? 'Enabled' : 'Disabled',
        'fsockopen_enabled' => function_exists('fsockopen') ? 'Yes' : 'No',
        'exec_enabled' => function_exists('exec') ? 'Yes' : 'No',
        'curl_enabled' => function_exists('curl_version') ? 'Yes' : 'No'
    ];
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mikrotik Connection Diagnostic</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .test-section {
            margin-bottom: 30px;
        }

        .test-result {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #ccc;
        }

        .test-result.success {
            border-left-color: #28a745;
            background: #d4edda;
        }

        .test-result.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }

        .test-result.warning {
            border-left-color: #ffc107;
            background: #fff3cd;
        }

        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            min-width: 150px;
        }

        .value {
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-badge.success {
            background: #28a745;
            color: white;
        }

        .status-badge.error {
            background: #dc3545;
            color: white;
        }

        .status-badge.warning {
            background: #ffc107;
            color: #333;
        }

        pre {
            background: #263238;
            color: #aed581;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 12px;
            margin-top: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #667eea;
        }

        .info-item strong {
            color: #667eea;
            display: block;
            margin-bottom: 5px;
        }

        .refresh-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .refresh-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .timestamp {
            color: #999;
            font-size: 12px;
            margin-top: 20px;
            text-align: center;
        }

        .diagnostic-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .diagnostic-summary h3 {
            margin-bottom: 15px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        .summary-item .number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .summary-item .text {
            font-size: 12px;
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🔧 Mikrotik Connection Diagnostic Tool</h1>
            <p>Tool untuk mendiagnosis masalah koneksi ke Mikrotik Router. Klik tombol di bawah untuk refresh diagnostic.</p>
            <button class="refresh-btn" onclick="location.reload()">🔄 Refresh Diagnostic</button>
        </div>

        <?php
        $totalTests = count($mikrotik_configs);
        $successCount = 0;
        $failCount = 0;

        // System Information
        $sysInfo = getSystemInfo();
        ?>

        <div class="card">
            <h2>📊 System Information</h2>
            <div class="info-grid">
                <?php foreach ($sysInfo as $key => $value): ?>
                    <div class="info-item">
                        <strong><?= ucwords(str_replace('_', ' ', $key)) ?></strong>
                        <span><?= htmlspecialchars($value) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($mikrotik_configs as $index => $config): ?>
            <?php
            $serverNum = $index + 1;

            // Test 1: DNS Resolution
            $dnsTest = testDNS($config['host']);

            // Test 2: Ping
            $pingTest = testPing($config['host']);

            // Test 3: Port Check
            $portTest = testPort($config['host'], $config['port']);

            $allTestsPassed = $pingTest['success'] && $portTest['success'];

            if ($allTestsPassed) {
                $successCount++;
            } else {
                $failCount++;
            }
            ?>

            <div class="card">
                <h2>
                    <?= $allTestsPassed ? '✅' : '❌' ?>
                    <?= htmlspecialchars($config['name']) ?>
                    <span class="status-badge <?= $allTestsPassed ? 'success' : 'error' ?>">
                        <?= $allTestsPassed ? 'ONLINE' : 'OFFLINE' ?>
                    </span>
                </h2>

                <div class="diagnostic-summary">
                    <h3>Diagnostic Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="number"><?= $dnsTest['is_ip_address'] ? '✓' : ($dnsTest['success'] ? '✓' : '✗') ?></div>
                            <div class="text">DNS Resolution</div>
                        </div>
                        <div class="summary-item">
                            <div class="number"><?= $pingTest['success'] ? '✓' : '✗' ?></div>
                            <div class="text">Network Ping</div>
                        </div>
                        <div class="summary-item">
                            <div class="number"><?= $portTest['success'] ? '✓' : '✗' ?></div>
                            <div class="text">Port <?= $config['port'] ?></div>
                        </div>
                        <div class="summary-item">
                            <div class="number"><?= $portTest['response_time'] ?></div>
                            <div class="text">Response Time</div>
                        </div>
                    </div>
                </div>

                <!-- Test 1: DNS -->
                <div class="test-section">
                    <h3>1️⃣ DNS Resolution Test</h3>
                    <div class="test-result <?= $dnsTest['success'] || $dnsTest['is_ip_address'] ? 'success' : 'error' ?>">
                        <div><span class="label">Hostname:</span> <span class="value"><?= htmlspecialchars($config['host']) ?></span></div>
                        <div><span class="label">Resolved IP:</span> <span class="value"><?= htmlspecialchars($dnsTest['resolved_ip']) ?></span></div>
                        <div><span class="label">Type:</span> <span class="value"><?= $dnsTest['is_ip_address'] ? 'IP Address (no DNS lookup needed)' : 'Hostname' ?></span></div>
                    </div>
                </div>

                <!-- Test 2: Ping -->
                <div class="test-section">
                    <h3>2️⃣ Network Ping Test</h3>
                    <div class="test-result <?= $pingTest['success'] ? 'success' : 'error' ?>">
                        <div><span class="label">Status:</span>
                            <span class="status-badge <?= $pingTest['success'] ? 'success' : 'error' ?>">
                                <?= $pingTest['success'] ? 'HOST REACHABLE' : 'HOST UNREACHABLE' ?>
                            </span>
                        </div>
                        <div><span class="label">Command:</span> <code><?= htmlspecialchars($pingTest['cmd']) ?></code></div>

                        <?php if (!$pingTest['success']): ?>
                            <div style="margin-top: 15px; padding: 10px; background: #fff; border-radius: 5px;">
                                <strong style="color: #dc3545;">⚠️ Kemungkinan Penyebab:</strong>
                                <ul style="margin-top: 10px; margin-left: 20px;">
                                    <li>Mikrotik mati atau tidak tersambung ke jaringan</li>
                                    <li>IP address salah</li>
                                    <li>Firewall memblokir ICMP ping</li>
                                    <li>Network routing bermasalah</li>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <details style="margin-top: 10px;">
                            <summary style="cursor: pointer; color: #667eea;">Click to see ping output</summary>
                            <pre><?= htmlspecialchars($pingTest['output']) ?></pre>
                        </details>
                    </div>
                </div>

                <!-- Test 3: Port -->
                <div class="test-section">
                    <h3>3️⃣ API Port Test (<?= $config['port'] ?>)</h3>
                    <div class="test-result <?= $portTest['success'] ? 'success' : 'error' ?>">
                        <div><span class="label">Port Status:</span>
                            <span class="status-badge <?= $portTest['success'] ? 'success' : 'error' ?>">
                                <?= $portTest['success'] ? 'OPEN' : 'CLOSED/FILTERED' ?>
                            </span>
                        </div>
                        <div><span class="label">Response Time:</span> <span class="value"><?= htmlspecialchars($portTest['response_time']) ?></span></div>

                        <?php if (!$portTest['success']): ?>
                            <div><span class="label">Error Code:</span> <span class="value"><?= htmlspecialchars($portTest['errno']) ?></span></div>
                            <div><span class="label">Error Message:</span> <span class="value"><?= htmlspecialchars($portTest['errstr']) ?></span></div>

                            <div style="margin-top: 15px; padding: 10px; background: #fff; border-radius: 5px;">
                                <strong style="color: #dc3545;">⚠️ Kemungkinan Penyebab:</strong>
                                <ul style="margin-top: 10px; margin-left: 20px;">
                                    <li>API Service tidak aktif di Mikrotik</li>
                                    <li>Port salah (default API port = 8728)</li>
                                    <li>Firewall Mikrotik memblokir koneksi</li>
                                    <li>Router overload atau hang</li>
                                </ul>

                                <strong style="color: #dc3545; display: block; margin-top: 15px;">💡 Solusi:</strong>
                                <ol style="margin-top: 10px; margin-left: 20px;">
                                    <li>Login ke Mikrotik via Winbox atau SSH</li>
                                    <li>Jalankan command: <code>/ip service set api disabled=no port=8728</code></li>
                                    <li>Cek firewall: <code>/ip firewall filter print where chain=input</code></li>
                                    <li>Allow API dari IP server: <code>/ip service set api address=0.0.0.0/0</code></li>
                                </ol>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kesimpulan -->
                <div class="test-section">
                    <h3>📋 Kesimpulan</h3>
                    <?php if ($allTestsPassed): ?>
                        <div class="test-result success">
                            <strong style="font-size: 16px;">✅ Koneksi ke Mikrotik BERHASIL!</strong>
                            <p style="margin-top: 10px;">Semua test berhasil. Mikrotik dapat dijangkau dan API port terbuka. Masalah kemungkinan ada pada:</p>
                            <ul style="margin-top: 10px; margin-left: 20px;">
                                <li>Username atau password salah</li>
                                <li>User tidak memiliki permission untuk API</li>
                                <li>Library RouterOS API bermasalah</li>
                            </ul>
                            <p style="margin-top: 10px;"><strong>Next Step:</strong> Cek kredensial login di aplikasi dan pastikan user memiliki group dengan policy: api,read,write</p>
                        </div>
                    <?php else: ?>
                        <div class="test-result error">
                            <strong style="font-size: 16px;">❌ Koneksi ke Mikrotik GAGAL!</strong>
                            <p style="margin-top: 10px;">Masalah terdeteksi pada layer network. Ini BUKAN masalah aplikasi, tapi masalah infrastruktur:</p>
                            <ul style="margin-top: 10px; margin-left: 20px;">
                                <?php if (!$pingTest['success']): ?>
                                    <li><strong>Network Layer:</strong> Mikrotik tidak dapat dijangkau via ping (Layer 3 problem)</li>
                                <?php endif; ?>
                                <?php if (!$portTest['success']): ?>
                                    <li><strong>Transport Layer:</strong> Port API tidak terbuka atau diblokir firewall (Layer 4 problem)</li>
                                <?php endif; ?>
                            </ul>
                            <p style="margin-top: 15px;"><strong>🔧 Action Required:</strong></p>
                            <ol style="margin-left: 20px;">
                                <li>Cek Mikrotik fisik apakah nyala dan terkoneksi</li>
                                <li>Cek kabel network dan switch</li>
                                <li>Login Mikrotik via console/Winbox untuk cek service API</li>
                                <li>Disable firewall sementara untuk testing</li>
                            </ol>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Connection Config -->
                <div class="test-section">
                    <h3>⚙️ Connection Configuration</h3>
                    <div class="test-result">
                        <div><span class="label">Host:</span> <code><?= htmlspecialchars($config['host']) ?></code></div>
                        <div><span class="label">Port:</span> <code><?= htmlspecialchars($config['port']) ?></code></div>
                        <div><span class="label">Username:</span> <code><?= htmlspecialchars($config['username']) ?></code></div>
                        <div><span class="label">Password:</span> <code><?= str_repeat('*', strlen($config['password'])) ?></code></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Overall Summary -->
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h2 style="color: white; border-bottom-color: white;">📈 Overall Diagnostic Summary</h2>
            <div class="summary-grid" style="margin-top: 20px;">
                <div class="summary-item">
                    <div class="number"><?= $totalTests ?></div>
                    <div class="text">Total Servers</div>
                </div>
                <div class="summary-item">
                    <div class="number" style="color: #28a745;"><?= $successCount ?></div>
                    <div class="text">Online</div>
                </div>
                <div class="summary-item">
                    <div class="number" style="color: #dc3545;"><?= $failCount ?></div>
                    <div class="text">Offline</div>
                </div>
                <div class="summary-item">
                    <div class="number"><?= $totalTests > 0 ? round(($successCount / $totalTests) * 100) : 0 ?>%</div>
                    <div class="text">Success Rate</div>
                </div>
            </div>
        </div>

        <div class="timestamp">
            Last diagnostic run: <?= date('Y-m-d H:i:s') ?> | Auto-refresh: <a href="javascript:location.reload()" style="color: white;">Click here</a>
        </div>
    </div>
</body>

</html>