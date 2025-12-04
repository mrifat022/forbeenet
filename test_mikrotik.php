<?php
// Test Mikrotik Connection
echo "=== MIKROTIK CONNECTION TEST ===\n\n";

// Ganti dengan IP Mikrotik Anda
$host = '41.216.186.50'; // <-- GANTI INI
$port = 8222;
$username = 'ripat';    // <-- GANTI INI
$password = 'ripat';         // <-- GANTI INI

echo "Testing connection to Mikrotik:\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Username: $username\n\n";

// Step 1: Check sockets extension
echo "1. Checking sockets extension... ";
if (!extension_loaded('sockets')) {
    echo "FAILED!\n";
    echo "   Extension sockets not loaded.\n";
    exit(1);
}
echo "OK\n";

// Step 2: Create socket
echo "2. Creating socket... ";
$socket = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) {
    echo "FAILED!\n";
    echo "   Error: " . socket_strerror(socket_last_error()) . "\n";
    exit(1);
}
echo "OK\n";

// Step 3: Set timeout
echo "3. Setting timeout (5 seconds)... ";
socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 5, 'usec' => 0]);
socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, ['sec' => 5, 'usec' => 0]);
echo "OK\n";

// Step 4: Test network connectivity
echo "4. Testing network connectivity to $host:$port... ";
if (!@socket_connect($socket, $host, $port)) {
    $error = socket_strerror(socket_last_error($socket));
    echo "FAILED!\n";
    echo "   Error: $error\n\n";
    echo "Possible causes:\n";
    echo "   - Mikrotik IP is wrong or not reachable\n";
    echo "   - Mikrotik API service is not enabled\n";
    echo "   - Firewall blocking connection\n";
    echo "   - Network issue\n\n";
    echo "To enable API in Mikrotik:\n";
    echo "   /ip service enable api\n";
    echo "   /ip service set api port=8728\n";
    socket_close($socket);
    exit(1);
}
echo "SUCCESS!\n";

echo "5. Connection established to Mikrotik!\n";
echo "   Socket is connected and ready.\n";

socket_close($socket);

echo "\n=== CONNECTION TEST PASSED ===\n";
echo "\nYou can now use Mikrotik API.\n";
echo "Try adding this server in the web interface.\n";
