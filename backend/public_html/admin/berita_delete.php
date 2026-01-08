<?php
// admin/berita_delete.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare('SELECT foto FROM berita WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($foto);
$stmt->fetch();
$stmt->close();
if ($foto && file_exists('../uploads/berita/'.$foto)) {
    unlink('../uploads/berita/'.$foto);
}
$stmt2 = $conn->prepare('DELETE FROM berita WHERE id = ?');
$stmt2->bind_param('i', $id);
$stmt2->execute();
$stmt2->close();
header('Location: berita.php');
exit;
?>