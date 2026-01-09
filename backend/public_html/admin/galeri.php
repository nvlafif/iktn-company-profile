<?php
// admin/galeri.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$result = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Daftar Galeri</h1>
        <a href="galeri_add.php" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Galeri</a>
        <table class="min-w-full bg-white rounded shadow">
            <thead>
                <tr>
                    <th class="py-2 px-4">Foto</th>
                    <th class="py-2 px-4">Judul</th>
                    <th class="py-2 px-4">Deskripsi</th>
                    <th class="py-2 px-4">Lokasi</th>
                    <th class="py-2 px-4">Tanggal</th>
                    <th class="py-2 px-4">Sosmed</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="py-2 px-4"><img src="../uploads/galeri/<?= htmlspecialchars($row['foto']) ?>" class="h-16" alt="Foto"></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($row['judul']) ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($row['deskripsi']) ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td class="py-2 px-4"><?= $row['created_at'] ?></td>
                    <td class="py-2 px-4">
                        <a href="galeri_edit.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a> |
                        <a href="galeri_delete.php?id=<?= $row['id'] ?>" class="text-red-600" onclick="return confirm('Hapus galeri ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="dashboard.php" class="mt-8 inline-block text-gray-600">Kembali ke Dashboard</a>
    </div>
</body>
</html>
