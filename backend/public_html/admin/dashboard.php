<?php
// admin/dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="galeri.php" class="block bg-blue-600 text-white p-6 rounded shadow text-center font-bold">Kelola Galeri</a>
            <a href="berita.php" class="block bg-green-600 text-white p-6 rounded shadow text-center font-bold">Kelola Berita</a>
        </div>
                <div class="mt-8 flex flex-col md:flex-row gap-4 items-start">
                    <a href="http://localhost/IKTN-Project/index.html" class="inline-block bg-gray-300 text-gray-800 px-4 py-2 rounded shadow">Kembali</a>
                    <a href="logout.php" class="inline-block text-red-600">Logout</a>
                </div>
    </div>
</body>
</html>