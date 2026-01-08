<?php
// index.php (Frontend Galeri & Berita)
include 'config/database.php';
// ...existing code...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6">Galeri</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $result = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT 6");
            while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded shadow p-4">
                <img src="uploads/galeri/<?= htmlspecialchars($row['foto']) ?>" class="w-full h-48 object-cover mb-2" alt="Foto Galeri">
                <h2 class="font-semibold text-lg"><?= htmlspecialchars($row['judul']) ?></h2>
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                <span class="text-xs text-gray-500">Lokasi: <?= htmlspecialchars($row['lokasi']) ?> | <?= $row['created_at'] ?></span>
            </div>
            <?php endwhile; ?>
        </div>

        <h1 class="text-3xl font-bold mt-12 mb-6">Berita</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php
            $result = $conn->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 6");
            while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded shadow p-4">
                <img src="uploads/berita/<?= htmlspecialchars($row['foto']) ?>" class="w-full h-48 object-cover mb-2" alt="Foto Berita">
                <h2 class="font-semibold text-lg"><?= htmlspecialchars($row['judul']) ?></h2>
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                <div class="flex space-x-2 mt-2">
                    <?php if ($row['youtube']): ?>
                        <a href="<?= htmlspecialchars($row['youtube']) ?>" target="_blank"><img src="img/youtube.svg" class="h-6" alt="YouTube"></a>
                    <?php endif; ?>
                    <?php if ($row['instagram']): ?>
                        <a href="<?= htmlspecialchars($row['instagram']) ?>" target="_blank"><img src="img/instagram.svg" class="h-6" alt="Instagram"></a>
                    <?php endif; ?>
                    <?php if ($row['facebook']): ?>
                        <a href="<?= htmlspecialchars($row['facebook']) ?>" target="_blank"><img src="img/facebook.svg" class="h-6" alt="Facebook"></a>
                    <?php endif; ?>
                    <?php if ($row['tiktok']): ?>
                        <a href="<?= htmlspecialchars($row['tiktok']) ?>" target="_blank"><img src="img/tiktok.svg" class="h-6" alt="TikTok"></a>
                    <?php endif; ?>
                </div>
                <span class="text-xs text-gray-500"><?= $row['created_at'] ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>