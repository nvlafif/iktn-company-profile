<?php
// admin/berita.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$result = $conn->query("SELECT * FROM berita ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
                <h1 class="text-2xl font-bold mb-6">Daftar Berita</h1>
                <div style="margin-bottom: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="berita_add.php" class="bg-green-600 text-white px-4 py-2 rounded inline-block">Tambah Berita</a>
                    <a href="dashboard.php" class="bg-blue-600 text-white px-4 py-2 rounded inline-block">Kembali ke Dashboard</a>
                </div>
        <table class="min-w-full bg-white rounded shadow">
            <thead>
                <tr>
                    <th class="py-2 px-4">Foto</th>
                    <th class="py-2 px-4">Judul</th>
                    <th class="py-2 px-4">Deskripsi</th>
                    <th class="py-2 px-4">Tanggal</th>
                    <th class="py-2 px-4">Sosmed</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="py-2 px-4"><img src="../uploads/berita/<?= htmlspecialchars($row['foto']) ?>" class="h-16" alt="Foto"></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($row['judul']) ?></td>
                                        <td class="py-2 px-4">
                                            <?php
                                                $words = explode(' ', strip_tags($row['deskripsi']));
                                                $short = implode(' ', array_slice($words, 0, 20));
                                                echo htmlspecialchars($short);
                                                if (count($words) > 20) echo '...';
                                            ?>
                                        </td>
                    <td class="py-2 px-4"><?= $row['created_at'] ?></td>
                                        <td class="py-2 px-4">
                                                <?php if ($row['youtube']): ?>
                                                    <a href="<?= htmlspecialchars($row['youtube']) ?>" target="_blank" title="YouTube" style="margin-right:8px; font-weight:bold; color:#d00;">YT</a>
                                                <?php endif; ?>
                                                <?php if ($row['instagram']): ?>
                                                    <a href="<?= htmlspecialchars($row['instagram']) ?>" target="_blank" title="Instagram" style="margin-right:8px; font-weight:bold; color:#E1306C;">IG</a>
                                                <?php endif; ?>
                                                <?php if ($row['facebook']): ?>
                                                    <a href="<?= htmlspecialchars($row['facebook']) ?>" target="_blank" title="Facebook" style="margin-right:8px; font-weight:bold; color:#1877f3;">FB</a>
                                                <?php endif; ?>
                                                <?php if ($row['tiktok']): ?>
                                                    <a href="<?= htmlspecialchars($row['tiktok']) ?>" target="_blank" title="TikTok" style="margin-right:8px; font-weight:bold; color:#000;">TT</a>
                                                <?php endif; ?>
                                        </td>
                                        <td class="py-2 px-4">
                                                <a href="berita_edit.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a> |
                                                <a href="berita_delete.php?id=<?= $row['id'] ?>" class="text-red-600" onclick="return confirm('Hapus berita ini?')">Hapus</a>
                                        </td>
                </tr>
                <?php endwhile; ?>
