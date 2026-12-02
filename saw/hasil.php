<?php
require 'config.php';
cek_login();

$saw = hitung_saw(get_kriteria($pdo), get_alternatif($pdo), get_matriks($pdo));

$judul = 'Hasil Perangkingan';
require 'layout/header.php';

if (!$saw['lengkap']): ?>
    <div class="alert alert-warning">Data penilaian belum lengkap. Lengkapi di menu <a href="penilaian.php">Penilaian</a>.</div>
<?php else: $top = $saw['ranking'][0]; ?>

<div class="card winner">
    <div class="trophy">🏆</div>
    <div>
        <span class="muted">Rekomendasi Penerima Beasiswa Terbaik</span>
        <h2><?= e($top['kode']) ?> — <?= e($top['nama']) ?></h2>
        <span>Nilai preferensi V = <b><?= angka($top['nilai_v']) ?></b></span>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h3>Tabel Ranking</h3>
        <div>
            <a href="premium.php?fitur=Cetak+Laporan+PDF" class="btn btn-sm btn-locked">🖨️ Cetak PDF 🔒</a>
            <a href="premium.php?fitur=Export+Excel" class="btn btn-sm btn-locked">📊 Export Excel 🔒</a>
            <a href="premium.php?fitur=Grafik+Hasil" class="btn btn-sm btn-locked">📈 Grafik 🔒</a>
        </div>
    </div>
    <table>
        <thead><tr><th width="80">Ranking</th><th>Kode</th><th>Nama Alternatif</th><th>Nilai V</th><th>Keterangan</th></tr></thead>
        <tbody>
        <?php foreach ($saw['ranking'] as $i => $r): ?>
            <tr class="<?= $i == 0 ? 'row-top' : '' ?>">
                <td class="center"><span class="rank">#<?= $i + 1 ?></span></td>
                <td><?= e($r['kode']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><b><?= angka($r['nilai_v']) ?></b>
                    <div class="bar"><span style="width:<?= round($r['nilai_v'] * 100, 1) ?>%"></span></div></td>
                <td><?= $i == 0 ? '<span class="tag tag-benefit">Direkomendasikan</span>' : '-' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif;
require 'layout/footer.php'; ?>
