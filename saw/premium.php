<?php
require 'config.php';
cek_login();

$fitur = trim($_GET['fitur'] ?? '');

$daftar = [
    ['Login admin', true, true],
    ['CRUD kriteria & alternatif', 'Tambah & hapus saja', 'Lengkap (tambah, edit, hapus)'],
    ['Jumlah kriteria', 'Maks. ' . DEMO_MAX_KRITERIA, 'Tanpa batas'],
    ['Jumlah alternatif', 'Maks. ' . DEMO_MAX_ALTERNATIF, 'Tanpa batas'],
    ['Perhitungan SAW step-by-step', true, true],
    ['Sub kriteria (nilai dari pilihan / range)', false, true],
    ['Import data dari Excel', false, true],
    ['Cetak laporan PDF (kop surat, tanda tangan)', false, true],
    ['Export Excel', false, true],
    ['Grafik hasil perangkingan', false, true],
    ['Manajemen user & multi level (admin/pimpinan)', false, true],
    ['Riwayat perhitungan per periode', false, true],
    ['Tanpa watermark & banner demo', false, true],
    ['Studi kasus & judul sesuai skripsi kamu', false, true],
    ['Bantuan instalasi + penjelasan alur program', false, true],
    ['Bisa request metode lain (AHP, TOPSIS, WP, MOORA, dll)', false, true],
];

function sel($v)
{
    if ($v === true) return '<span class="yes">✔</span>';
    if ($v === false) return '<span class="no">✖</span>';
    return e($v);
}

$pesan_wa = $fitur
    ? "Halo SUKIDEV, saya sudah coba demo SPK Metode SAW dan ingin unlock fitur \"$fitur\" / versi full."
    : 'Halo SUKIDEV, saya sudah coba demo SPK Metode SAW dan ingin order versi full untuk skripsi saya.';

$judul = 'Upgrade ke Versi Full';
require 'layout/header.php';
?>
<?php if ($fitur): ?>
    <div class="card locked-box">
        <div class="big-lock">🔒</div>
        <h2>Fitur "<?= e($fitur) ?>" hanya tersedia di Versi Full</h2>
        <p>Versi demo ini dibuat untuk contoh. Untuk membuka fitur ini dan fitur premium lainnya, silakan hubungi <b>SUKIDEV</b>.</p>
        <a class="btn btn-wa" href="<?= link_wa($pesan_wa) ?>" target="_blank">💬 Chat WhatsApp <?= SUKIDEV_WA_TAMPIL ?></a>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Perbandingan Versi Demo vs Versi Full</h3>
    <table class="compare">
        <thead><tr><th>Fitur</th><th class="center">Demo (Free)</th><th class="center full">Full (Berbayar)</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $d): ?>
            <tr><td><?= e($d[0]) ?></td><td class="center"><?= sel($d[1]) ?></td><td class="center full"><?= sel($d[2]) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card promo">
    <h3>Kenapa pilih SUKIDEV?</h3>
    <ul>
        <li>Spesialis program &amp; website skripsi — PHP Native, Laravel, JS, React, dan lainnya.</li>
        <li>Harga menyesuaikan kebutuhan &amp; kantong mahasiswa.</li>
        <li>🎁 Promo: <b>bawa 1 teman, dapat 1 jasa program/website skripsi gratis!</b></li>
    </ul>
    <a class="btn btn-wa" href="<?= link_wa($pesan_wa) ?>" target="_blank">💬 Hubungi SUKIDEV via WhatsApp</a>
    <a class="btn btn-outline" href="<?= SUKIDEV_WEB ?>" target="_blank">🌐 Kunjungi Website SUKIDEV</a>
</div>
<?php require 'layout/footer.php'; ?>
