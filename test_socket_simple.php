<?php
// Simple socket test
echo "=== SOCKET TEST ===\n\n";

echo "1. Extension loaded: " . (extension_loaded('sockets') ? "YES\n" : "NO\n");

if (!extension_loaded('sockets')) {
    echo "\nERROR: Sockets extension not loaded!\n";
    echo "Please enable extension=sockets in php.ini and restart Apache\n";
    exit(1);
}

echo "2. Creating socket... ";
$socket = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) {
    echo "FAILED: " . socket_strerror(socket_last_error()) . "\n";
    exit(1);
}
echo "OK\n";

echo "3. Setting socket options... ";
socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 3, 'usec' => 0]);
socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, ['sec' => 3, 'usec' => 0]);
echo "OK\n";

// Test with Google DNS (always reachable)
$test_host = '8.8.8.8';
$test_port = 53;

echo "4. Testing connection to $test_host:$test_port... ";
if (@socket_connect($socket, $test_host, $test_port)) {
    echo "SUCCESS\n";
    socket_close($socket);
} else {
    echo "FAILED: " . socket_strerror(socket_last_error($socket)) . "\n";
    socket_close($socket);
}

echo "\n=== Sockets extension is working! ===\n";
echo "\nNow you can test Mikrotik connection.\n";
echo "Make sure:\n";
echo "1. Mikrotik IP is correct\n";
echo "2. Mikrotik API service is enabled (port 8728)\n";
echo "3. Username and password are correct\n";
echo "4. Firewall allows connection from this server\n";
