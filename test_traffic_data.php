<?php
require __DIR__ . '/vendor/autoload.php';

use RouterOS\Client;
use RouterOS\Query;

echo "=== MIKROTIK TRAFFIC DATA TEST ===\n\n";

// Configuration - sesuaikan dengan data Mikrotik Anda
$config = [
    'host' => '41.216.186.50',
    'user' => 'ripat',
    'pass' => 'ripat',
    'port' => 8223,
];

// PPPoE user untuk di-test - sesuaikan dengan pelanggan yang sedang online
$pppoe_user = '7001/wingko'; // Ganti dengan user yang sedang online

try {
    echo "1. Connecting to Mikrotik {$config['host']}:{$config['port']}...\n";
    $client = new Client($config);
    echo "   Connected!\n\n";

    echo "2. Querying active PPPoE connections for user: {$pppoe_user}...\n";
    $query = new Query('/ppp/active/print');
    $query->where('name', $pppoe_user);
    $response = $client->query($query)->read();

    if (empty($response)) {
        echo "   User not found or not online!\n\n";
        echo "3. Listing ALL active connections:\n";
        $query = new Query('/ppp/active/print');
        $response = $client->query($query)->read();

        if (empty($response)) {
            echo "   No active connections found!\n";
        } else {
            foreach ($response as $i => $connection) {
                echo "\n   Connection #" . ($i + 1) . ":\n";
                echo "   Name: " . ($connection['name'] ?? 'N/A') . "\n";
                echo "   Address: " . ($connection['address'] ?? 'N/A') . "\n";
                echo "   Uptime: " . ($connection['uptime'] ?? 'N/A') . "\n";

                // Print ALL fields
                echo "\n   ALL FIELDS:\n";
                foreach ($connection as $key => $value) {
                    echo "      $key: $value\n";
                }
            }
        }
    } else {
        echo "   User found!\n\n";
        $connection = $response[0];

        echo "3. Connection Details:\n";
        echo "   Name: " . ($connection['name'] ?? 'N/A') . "\n";
        echo "   Address: " . ($connection['address'] ?? 'N/A') . "\n";
        echo "   Uptime: " . ($connection['uptime'] ?? 'N/A') . "\n";
        echo "   Caller-ID (MAC): " . ($connection['caller-id'] ?? 'N/A') . "\n";

        echo "\n4. Traffic Data:\n";
        echo "   bytes-in-rate: " . ($connection['bytes-in-rate'] ?? 'NOT FOUND') . "\n";
        echo "   bytes-out-rate: " . ($connection['bytes-out-rate'] ?? 'NOT FOUND') . "\n";
        echo "   rx-rate: " . ($connection['rx-rate'] ?? 'NOT FOUND') . "\n";
        echo "   tx-rate: " . ($connection['tx-rate'] ?? 'NOT FOUND') . "\n";

        echo "\n5. ALL AVAILABLE FIELDS:\n";
        foreach ($connection as $key => $value) {
            echo "   $key: $value\n";
        }
    }

    echo "\n6. Querying PPPoE Secret for profile...\n";
    $query = new Query('/ppp/secret/print');
    $query->where('name', $pppoe_user);
    $secrets = $client->query($query)->read();

    if (!empty($secrets)) {
        echo "   Profile: " . ($secrets[0]['profile'] ?? 'N/A') . "\n";
        echo "   Service: " . ($secrets[0]['service'] ?? 'N/A') . "\n";
    } else {
        echo "   Secret not found!\n";
    }

    echo "\n=== TEST COMPLETED SUCCESSFULLY ===\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
