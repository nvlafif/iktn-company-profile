<?php
session_start();
include '../config/database.php';
$error = '';
if (isset($_POST['username'], $_POST['password'])) {
    $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ?');
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if (password_verify($_POST['password'], $hash)) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $id;
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-16 flex justify-center items-center min-h-screen">
        <form method="post" class="bg-white p-8 rounded shadow w-full max-w-sm">
            <h1 class="text-2xl font-bold mb-6 text-center">Login Admin</h1>
            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-2 mb-4 rounded text-center"><?= $error ?></div>
            <?php endif; ?>
            <label class="block mb-2">Username</label>
            <input type="text" name="username" required class="w-full mb-4 p-2 border rounded">
            <label class="block mb-2">Password</label>
            <input type="password" name="password" required class="w-full mb-6 p-2 border rounded">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Login</button>
        </form>
    </div>
</body>
</html>