<?php
// admin/galeri_delete.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare('SELECT foto FROM galeri WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($foto);
$stmt->fetch();
$stmt->close();
if ($foto && file_exists('../uploads/galeri/'.$foto)) {
    unlink('../uploads/galeri/'.$foto);
}
$stmt2 = $conn->prepare('DELETE FROM galeri WHERE id = ?');
$stmt2->bind_param('i', $id);
$stmt2->execute();
$stmt2->close();
header('Location: galeri.php');
exit;
?>