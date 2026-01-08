<?php
// config/database.php
$host = 'localhost';
$db   = 'databaseiktn';
$user = 'root';
$pass = '';

$conn = new mysqli('localhost', 'root', '', 'databaseiktn');
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}
?>