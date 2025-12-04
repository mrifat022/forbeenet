<?php
echo "<h2>PHP Info - Extension Sockets Test</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Sockets Extension Loaded:</strong> " . (extension_loaded('sockets') ? 'YES ✓' : 'NO ✗') . "</p>";

if (extension_loaded('sockets')) {
    echo "<p style='color: green;'><strong>Extension sockets AKTIF!</strong></p>";
    echo "<p>Anda dapat menggunakan Mikrotik API.</p>";
} else {
    echo "<p style='color: red;'><strong>Extension sockets TIDAK AKTIF!</strong></p>";
    echo "<h3>Solusi:</h3>";
    echo "<ol>";
    echo "<li>Buka file: <code>C:\\xampp\\php\\php.ini</code></li>";
    echo "<li>Cari baris: <code>;extension=sockets</code></li>";
    echo "<li>Hapus tanda <code>;</code> menjadi: <code>extension=sockets</code></li>";
    echo "<li><strong>RESTART Apache di XAMPP Control Panel</strong></li>";
    echo "<li>Refresh halaman ini</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<h3>Loaded Extensions:</h3>";
echo "<pre>";
print_r(get_loaded_extensions());
echo "</pre>";
