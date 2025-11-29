<?php
// Simple script to update pelanggan status
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'forbee_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "UPDATE pelanggan SET status = 1";
if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully. Affected rows: " . $conn->affected_rows;
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
