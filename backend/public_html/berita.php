<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Endpoint berita.php (API JSON untuk frontend)
header('Content-Type: application/json');
include 'config/database.php';
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi database gagal']);
    exit;
}
$result = $conn->query("SELECT id, judul, deskripsi, foto, created_at, youtube, instagram, facebook, tiktok FROM berita ORDER BY created_at DESC");
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Query berita gagal']);
    exit;
}
$berita = [];
while ($row = $result->fetch_assoc()) {
    $berita[] = [
        'id' => $row['id'],
        'title' => $row['judul'],
        'description' => $row['deskripsi'],
        'image' => $row['foto'],
        'date' => $row['created_at'],
        'youtube' => $row['youtube'],
        'instagram' => $row['instagram'],
        'facebook' => $row['facebook'],
        'tiktok' => $row['tiktok']
    ];
}
echo json_encode($berita);
?>