<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// galeri.php (API JSON untuk frontend)
header('Content-Type: application/json');
include 'config/database.php';
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi database gagal']);
    exit;
}
$result = $conn->query("SELECT id, judul, deskripsi, lokasi, foto, created_at FROM galeri ORDER BY created_at DESC");
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Query galeri gagal']);
    exit;
}
$galeri = [];
while ($row = $result->fetch_assoc()) {
    $galeri[] = [
        'id' => $row['id'],
        'title' => $row['judul'],
        'description' => $row['deskripsi'],
        'lokasi' => $row['lokasi'],
        'image_path' => $row['foto'],
        'created_at' => $row['created_at']
    ];
}
echo json_encode($galeri);
?>