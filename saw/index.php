<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);
$saw = hitung_saw($kriteria, $alternatif, get_matriks($pdo));
$terbaik = $saw['lengkap'] ? $saw['ranking'][0] : null;

$judul = 'Dashboard';
require 'layout/header.php';
?>
<div class="cards">
    <div class="card stat">
        <span>Kriteria</span>
        <b><?= count($kriteria) ?> <small>/ <?= DEMO_MAX_KRITERIA ?></small></b>
    </div>
    <div class="card stat">
        <span>Alternatif</span>
        <b><?= count($alternatif) ?> <small>/ <?= DEMO_MAX_ALTERNATIF ?></small></b>
    </div>
    <div class="card stat">
        <span>Peringkat 1</span>
        <b class="sm"><?= $terbaik ? e($terbaik['nama']) : '-' ?></b>
    </div>
    <div class="card stat">
        <span>Nilai V Tertinggi</span>
        <b><?= $terbaik ? angka($terbaik['nilai_v']) : '-' ?></b>
    </div>
</div>

<div class="card">
    <h3>Tentang Metode SAW</h3>
    <p><b>Simple Additive Weighting (SAW)</b> atau metode penjumlahan terbobot adalah metode SPK yang mencari
        penjumlahan terbobot dari rating kinerja setiap alternatif pada semua kriteria.</p>
    <ol>
        <li>Menentukan kriteria (C<sub>j</sub>), bobot (W<sub>j</sub>), dan jenis kriteria (benefit / cost).</li>
        <li>Menentukan rating kecocokan setiap alternatif terhadap setiap kriteria (matriks X).</li>
        <li>Normalisasi matriks: <code>benefit: r = x / max(x)</code> &nbsp; <code>cost: r = min(x) / x</code></li>
        <li>Menghitung nilai preferensi: <code>V<sub>i</sub> = Σ W<sub>j</sub> × r<sub>ij</sub></code></li>
        <li>Alternatif dengan nilai V terbesar adalah alternatif terbaik.</li>
    </ol>
</div>

<div class="card promo">
    <h3>⭐ Batasan Versi Demo</h3>
    <ul>
        <li>Maksimal <b><?= DEMO_MAX_KRITERIA ?> kriteria</b> dan <b><?= DEMO_MAX_ALTERNATIF ?> alternatif</b>.</li>
        <li>Edit data, cetak PDF, export Excel, grafik, sub kriteria, manajemen user &amp; riwayat periode <b>dikunci</b>.</li>
    </ul>
    <a class="btn btn-wa" href="<?= link_wa() ?>" target="_blank">💬 Unlock Versi Full via WhatsApp</a>
    <a class="btn btn-outline" href="premium.php">Lihat Perbandingan Fitur</a>
</div>
<?php require 'layout/footer.php'; ?>
