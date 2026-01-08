<?php
// admin/galeri_add.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../config/database.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $lokasi = $_POST['lokasi'];
    $foto = $_FILES['foto'];
    if ($judul && $deskripsi && in_array($lokasi, ['Kantor','Lapangan'])) {
        if ($foto['size'] > 0 && $foto['size'] <= 2*1024*1024) {
            $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png'])) {
                $newname = time().'_'.rand(1000,9999).'.'.$ext;
                $target = '../uploads/galeri/'.$newname;
                if (move_uploaded_file($foto['tmp_name'], $target)) {
                    $stmt = $conn->prepare('INSERT INTO galeri (judul, deskripsi, lokasi, foto) VALUES (?, ?, ?, ?)');
                    $stmt->bind_param('ssss', $judul, $deskripsi, $lokasi, $newname);
                    if ($stmt->execute()) {
                        $success = 'Galeri berhasil ditambah!';
                    } else {
                        $error = 'Gagal simpan data.';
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
    } else {
        $error = 'Semua field wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Tambah Galeri</h1>
        <?php if ($error): ?><div class="bg-red-100 text-red-700 p-2 mb-2 rounded"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="bg-green-100 text-green-700 p-2 mb-2 rounded"><?= $success ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow w-full md:w-1/2">
            <label class="block mb-2">Judul <span class="text-red-600">*</span></label>
            <input type="text" name="judul" required class="w-full mb-4 p-2 border rounded">
            <label class="block mb-2">Deskripsi <span class="text-red-600">*</span></label>
            <textarea name="deskripsi" required class="w-full mb-4 p-2 border rounded"></textarea>
            <label class="block mb-2">Lokasi <span class="text-red-600">*</span></label>
            <select name="lokasi" required class="w-full mb-4 p-2 border rounded">
                <option value="">Pilih Lokasi</option>
                <option value="Kantor">Kantor</option>
                <option value="Lapangan">Lapangan</option>
            </select>
            <label class="block mb-2">Foto <span class="text-red-600">*</span></label>
            <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png" required class="w-full mb-4 p-2 border rounded" onchange="previewImage(event)">
            <div id="preview-container" class="mb-4"></div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="galeri.php" class="ml-4 text-gray-600">Kembali</a>
        </form>
    </div>
    <script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview-container');
        preview.innerHTML = '';
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="h-40 mx-auto rounded shadow">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>