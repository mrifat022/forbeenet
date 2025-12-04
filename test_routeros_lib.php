<?php
require_once __DIR__ . '/vendor/autoload.php';

use \RouterOS\Client;
use \RouterOS\Query;

echo "=== TEST DENGAN LIBRARY ROUTEROS-API-PHP ===\n\n";

$host = '41.216.186.50';
$port = 8222;
$username = 'ripat';
$password = 'ripat';

echo "Configuration:\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Username: $username\n\n";

try {
    echo "Connecting to Mikrotik...\n";

    $client = new Client([
        'host' => $host,
        'user' => $username,
        'pass' => $password,
        'port' => (int)$port,
    ]);

    echo "SUCCESS! Connected\n\n";

    echo "Getting system identity...\n";
    $query = new Query('/system/identity/print');
    $response = $client->query($query)->read();
    print_r($response);

    echo "\nGetting system resource...\n";
    $query = new Query('/system/resource/print');
    $response = $client->query($query)->read();
    print_r($response);

    echo "\n=== TEST BERHASIL ===\n";
} catch (\Exception $e) {
    echo "FAILED!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "Error code: " . $e->getCode() . "\n";
}
