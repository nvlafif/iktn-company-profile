<?php
// Jalankan file ini sekali saja, lalu hapus!
include '../config/database.php';
$username = 'admin';
$password = password_hash('admin091!@#', PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $password);
if ($stmt->execute()) {
    echo 'User admin berhasil dibuat!';
} else {
    echo 'Gagal membuat user: ' . $conn->error;
}
?>
