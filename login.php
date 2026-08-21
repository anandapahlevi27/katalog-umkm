<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION['admin'])) {
    header("Location: admin/");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: admin/");
        exit;
    }

    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>🔐 Login Admin</h2>
    <p style="margin:10px 0 20px;color:#687386">Masuk untuk mengelola katalog UMKM.</p>

    <?php if ($error): ?>
        <p style="color:#dc3545;margin-bottom:15px"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn-primary" name="login" type="submit">Login</button>
    </form>

    <p style="margin-top:20px"><a href="index.php">← Kembali ke halaman utama</a></p>
</div>
</body>
</html>
