<?php
// admin/berita_edit.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare('SELECT * FROM berita WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $foto = $_FILES['foto'];
    $youtube = trim($_POST['youtube']);
    $instagram = trim($_POST['instagram']);
    $facebook = trim($_POST['facebook']);
    $tiktok = trim($_POST['tiktok']);
    $newname = $row['foto'];
    if ($judul && $deskripsi) {
        if ($foto['size'] > 0) {
            if ($foto['size'] <= 2*1024*1024) {
                $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png'])) {
                    $newname = time().'_'.rand(1000,9999).'.'.$ext;
                    $target = '../uploads/berita/'.$newname;
                    if (move_uploaded_file($foto['tmp_name'], $target)) {
                        if ($row['foto'] && file_exists('../uploads/berita/'.$row['foto'])) {
                            unlink('../uploads/berita/'.$row['foto']);
                        }
                    } else {
                        $error = 'Upload gagal.';
                    }
                } else {
                    $error = 'Format foto harus JPG/JPEG/PNG.';
                }
            } else {
                $error = 'Ukuran foto max 2MB.';
            }
        }
        if (!$error) {
            $stmt2 = $conn->prepare('UPDATE berita SET judul=?, deskripsi=?, foto=?, youtube=?, instagram=?, facebook=?, tiktok=? WHERE id=?');
            $stmt2->bind_param('sssssssi', $judul, $deskripsi, $newname, $youtube, $instagram, $facebook, $tiktok, $id);
            if ($stmt2->execute()) {
                $success = 'Berita berhasil diupdate!';
            } else {
                $error = 'Gagal update data.';
            }
        }
    } else {
        $error = 'Judul dan deskripsi wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Edit Berita</h1>
        <?php if ($error): ?><div class="bg-red-100 text-red-700 p-2 mb-2 rounded"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="bg-green-100 text-green-700 p-2 mb-2 rounded"><?= $success ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow w-full md:w-1/2">
            <label class="block mb-2">Judul <span class="text-red-600">*</span></label>
            <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required class="w-full mb-4 p-2 border rounded">
            <label class="block mb-2">Deskripsi <span class="text-red-600">*</span></label>
            <textarea name="deskripsi" required class="w-full mb-4 p-2 border rounded"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
            <label class="block mb-2">Foto</label>
            <img src="../uploads/berita/<?= htmlspecialchars($row['foto']) ?>" class="h-32 mb-2" alt="Foto">
            <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="w-full mb-4 p-2 border rounded">
            <label class="block mb-2">Link YouTube</label>
            <input type="text" name="youtube" value="<?= htmlspecialchars($row['youtube']) ?>" class="w-full mb-2 p-2 border rounded">
            <label class="block mb-2">Link Instagram</label>
            <input type="text" name="instagram" value="<?= htmlspecialchars($row['instagram']) ?>" class="w-full mb-2 p-2 border rounded">
            <label class="block mb-2">Link Facebook</label>
            <input type="text" name="facebook" value="<?= htmlspecialchars($row['facebook']) ?>" class="w-full mb-2 p-2 border rounded">
            <label class="block mb-2">Link TikTok</label>
            <input type="text" name="tiktok" value="<?= htmlspecialchars($row['tiktok']) ?>" class="w-full mb-4 p-2 border rounded">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
            <a href="berita.php" class="ml-4 text-gray-600">Kembali</a>
        </form>
    </div>
</body>
</html>