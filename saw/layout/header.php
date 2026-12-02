<?php $hal = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Dashboard') ?> - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="demo-bar">
    ⚠️ Anda menggunakan <b>VERSI DEMO (FREE)</b> — fitur terbatas.
    <a href="<?= link_wa() ?>" target="_blank">Unlock versi FULL → Hubungi SUKIDEV (WA <?= SUKIDEV_WA_TAMPIL ?>)</a>
</div>
<div class="wrapper">
    <aside class="sidebar">
        <div class="brand">SPK <span>SAW</span><small><?= APP_VERSION ?></small></div>
        <nav>
            <p class="nav-title">Menu Utama</p>
            <a href="index.php" class="<?= $hal == 'index.php' ? 'active' : '' ?>">🏠 Dashboard</a>
            <a href="kriteria.php" class="<?= $hal == 'kriteria.php' ? 'active' : '' ?>">📋 Data Kriteria</a>
            <a href="alternatif.php" class="<?= $hal == 'alternatif.php' ? 'active' : '' ?>">👥 Data Alternatif</a>
            <a href="penilaian.php" class="<?= $hal == 'penilaian.php' ? 'active' : '' ?>">✏️ Penilaian</a>
            <a href="perhitungan.php" class="<?= $hal == 'perhitungan.php' ? 'active' : '' ?>">🧮 Perhitungan SAW</a>
            <a href="hasil.php" class="<?= $hal == 'hasil.php' ? 'active' : '' ?>">🏆 Hasil Ranking</a>

            <p class="nav-title">Fitur Premium</p>
            <?= menu_terkunci('🖨️ Cetak Laporan PDF', 'Cetak Laporan PDF') ?>
            <?= menu_terkunci('📊 Export Excel', 'Export Excel') ?>
            <?= menu_terkunci('📈 Grafik Hasil', 'Grafik Hasil') ?>
            <?= menu_terkunci('🧩 Sub Kriteria', 'Sub Kriteria') ?>
            <?= menu_terkunci('👤 Manajemen User', 'Manajemen User') ?>
            <?= menu_terkunci('🗂️ Riwayat Periode', 'Riwayat Periode') ?>
            <a href="premium.php" class="upgrade <?= $hal == 'premium.php' ? 'active' : '' ?>">⭐ Upgrade ke Full</a>

            <p class="nav-title">Akun</p>
            <a href="logout.php">🚪 Logout (<?= e($_SESSION['user']['nama']) ?>)</a>
        </nav>
    </aside>
    <main class="content">
        <div class="watermark">DEMO VERSION • SUKIDEV</div>
        <h1 class="page-title"><?= e($judul ?? '') ?></h1>
        <?= flash() ?>
