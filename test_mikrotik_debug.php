<?php
echo "=== MIKROTIK API DEBUG TEST ===\n\n";

// Test 1: Check sockets extension
echo "1. Checking sockets extension...\n";
if (!extension_loaded('sockets')) {
    echo "   FAILED: Sockets extension not loaded!\n";
    exit(1);
}
echo "   OK: Sockets extension loaded\n\n";

// Configuration
$host = '41.216.186.50';
$port = 8223; // Try API-SSL port
$username = 'ripat';
$password = 'ripat';

echo "2. Configuration:\n";
echo "   Host: $host\n";
echo "   Port: $port\n";
echo "   Username: $username\n\n";

// Test 2: Create socket
echo "3. Creating socket...\n";
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) {
    echo "   FAILED: " . socket_strerror(socket_last_error()) . "\n";
    exit(1);
}
echo "   OK: Socket created\n\n";

// Test 3: Set timeout
echo "4. Setting timeout (10 seconds)...\n";
socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 10, 'usec' => 0]);
socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, ['sec' => 10, 'usec' => 0]);
echo "   OK\n\n";

// Test 4: Connect
echo "5. Connecting to $host:$port...\n";
if (!@socket_connect($socket, $host, $port)) {
    $error = socket_strerror(socket_last_error($socket));
    echo "   FAILED: $error\n";
    socket_close($socket);
    exit(1);
}
echo "   OK: Connected successfully\n\n";

// Test 5: Read initial response
echo "6. Reading initial response (waiting for Mikrotik hello)...\n";
echo "   This may take a few seconds...\n";

// Try to read first byte to see what we get
$firstByte = @socket_read($socket, 1, PHP_BINARY_READ);

if ($firstByte === false) {
    $error = socket_strerror(socket_last_error($socket));
    echo "   FAILED: Cannot read from socket - $error\n";
    echo "   This means the server accepted connection but sent no data.\n";
    echo "   Possible causes:\n";
    echo "   - Port 8222 is not the Mikrotik API port\n";
    echo "   - Firewall is blocking the connection\n";
    echo "   - IP whitelist issue (your IP not in allowed list)\n";
    socket_close($socket);
    exit(1);
}

if ($firstByte === '') {
    echo "   FAILED: Connection closed by remote host\n";
    echo "   The server closed connection immediately after accepting it.\n";
    socket_close($socket);
    exit(1);
}

echo "   SUCCESS: Received first byte: 0x" . bin2hex($firstByte) . " (" . ord($firstByte) . ")\n";

// Try to read more data
echo "   Reading more data...\n";
$data = $firstByte;
while (true) {
    $byte = @socket_read($socket, 1, PHP_BINARY_READ);
    if ($byte === false || $byte === '') {
        break;
    }
    $data .= $byte;
    if (strlen($data) > 1000) {
        echo "   Read 1000+ bytes, stopping...\n";
        break;
    }
}

echo "   Total bytes read: " . strlen($data) . "\n";
echo "   Raw data (hex): " . bin2hex($data) . "\n";
echo "   Raw data (text): " . $data . "\n\n";

echo "7. Closing connection...\n";
socket_close($socket);
echo "   OK\n\n";

echo "=== TEST COMPLETED ===\n";
echo "\nIf you got here, the socket connection works!\n";
echo "Next step: Analyze the response format to implement proper protocol.\n";
