<?php
// Bootstrap CodeIgniter
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Config/Paths.php';

$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';

// Load MikrotikAPI
require_once __DIR__ . '/app/Libraries/MikrotikAPI.php';

use App\Libraries\MikrotikAPI;

echo "=== MIKROTIK API TEST (IMPROVED) ===\n\n";

// Konfigurasi Mikrotik - EDIT SESUAI DENGAN DATA ANDA
$host = '41.216.186.50';
$port = 8222;
$username = 'ripat';
$password = 'ripat'; // <-- GANTI INI

echo "Configuration:\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Username: $username\n\n";

echo "Step 1: Creating API instance...\n";
$api = new MikrotikAPI($host, $port, $username, $password);
echo "OK\n\n";

echo "Step 2: Connecting to Mikrotik...\n";
if (!$api->connect()) {
    echo "FAILED!\n";
    echo "Error: " . $api->getError() . "\n";
    exit(1);
}
echo "SUCCESS! Connected and logged in.\n\n";

echo "Step 3: Getting system identity...\n";
$identity = $api->getIdentity();
if ($identity === false) {
    echo "FAILED: " . $api->getError() . "\n";
} else {
    echo "SUCCESS!\n";
    print_r($identity);
    echo "\n";
}

echo "Step 4: Getting system resource...\n";
$resource = $api->getResource();
if ($resource === false) {
    echo "FAILED: " . $api->getError() . "\n";
} else {
    echo "SUCCESS!\n";
    print_r($resource);
    echo "\n";
}

echo "Step 5: Disconnecting...\n";
$api->disconnect();
echo "OK\n\n";

echo "=== TEST COMPLETED SUCCESSFULLY ===\n";
