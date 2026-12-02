<?php
require 'config.php';

if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama']];
        redirect('index.php', 'Selamat datang, ' . e($user['nama']) . '! Ini adalah versi DEMO.');
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<div class="login-box">
    <span class="badge-demo">VERSI DEMO</span>
    <h2>SPK Metode <span>SAW</span></h2>
    <p class="muted">Sistem Pendukung Keputusan Seleksi Penerima Beasiswa</p>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>
    <p class="hint">Akun demo: <b>admin</b> / <b>admin</b></p>
    <hr>
    <p class="muted small">Mau versi lengkap untuk skripsi kamu?<br>
        <a href="<?= link_wa() ?>" target="_blank">Hubungi SUKIDEV — WA <?= SUKIDEV_WA_TAMPIL ?></a></p>
</div>
</body>
</html>
