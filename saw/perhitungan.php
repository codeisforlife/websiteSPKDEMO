<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);
$matriks = get_matriks($pdo);
$saw = hitung_saw($kriteria, $alternatif, $matriks);

$judul = 'Perhitungan Metode SAW';
require 'layout/header.php';

if (!$saw['lengkap']): ?>
    <div class="alert alert-warning">Data belum lengkap. Pastikan semua alternatif sudah dinilai pada semua kriteria di menu
        <a href="penilaian.php">Penilaian</a>.</div>
<?php else: ?>

<div class="card">
    <h3>Langkah 1 — Kriteria &amp; Bobot Ternormalisasi (W)</h3>
    <p class="muted">W<sub>j</sub> = bobot<sub>j</sub> / Σ bobot</p>
    <table>
        <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th>Bobot</th><th>W</th></tr></thead>
        <tbody>
        <?php foreach ($kriteria as $k): ?>
            <tr><td><?= e($k['kode']) ?></td><td><?= e($k['nama']) ?></td>
                <td><span class="tag tag-<?= e($k['jenis']) ?>"><?= e($k['jenis']) ?></span></td>
                <td><?= angka($k['bobot'], 2) ?></td><td><?= angka($saw['bobot'][$k['id']]) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Langkah 2 — Matriks Keputusan (X)</h3>
    <div class="table-scroll">
    <table>
        <thead><tr><th>Alternatif</th><?php foreach ($kriteria as $k): ?><th><?= e($k['kode']) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $a): ?>
            <tr><td><?= e($a['kode']) ?> - <?= e($a['nama']) ?></td>
                <?php foreach ($kriteria as $k): ?><td><?= angka($matriks[$a['id']][$k['id']], 2) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr><th>Max</th><?php foreach ($kriteria as $k): ?><th><?= angka($saw['minmax'][$k['id']]['max'], 2) ?></th><?php endforeach; ?></tr>
        <tr><th>Min</th><?php foreach ($kriteria as $k): ?><th><?= angka($saw['minmax'][$k['id']]['min'], 2) ?></th><?php endforeach; ?></tr>
        </tfoot>
    </table>
    </div>
</div>

<div class="card">
    <h3>Langkah 3 — Matriks Ternormalisasi (R)</h3>
    <p class="muted">Benefit: r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>) &nbsp;•&nbsp; Cost: r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub></p>
    <div class="table-scroll">
    <table>
        <thead><tr><th>Alternatif</th><?php foreach ($kriteria as $k): ?><th><?= e($k['kode']) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $a): ?>
            <tr><td><?= e($a['kode']) ?> - <?= e($a['nama']) ?></td>
                <?php foreach ($kriteria as $k):
                    $x = $matriks[$a['id']][$k['id']];
                    $mm = $saw['minmax'][$k['id']];
                    $rumus = $k['jenis'] === 'benefit' ? angka($x, 2) . ' / ' . angka($mm['max'], 2) : angka($mm['min'], 2) . ' / ' . angka($x, 2);
                ?>
                    <td><?= angka($saw['normalisasi'][$a['id']][$k['id']]) ?><br><small class="muted"><?= $rumus ?></small></td>
                <?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<div class="card">
    <h3>Langkah 4 — Nilai Preferensi (V)</h3>
    <p class="muted">V<sub>i</sub> = Σ W<sub>j</sub> × r<sub>ij</sub></p>
    <table>
        <thead><tr><th>Alternatif</th><th>Perhitungan</th><th>V</th></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $a):
            $bagian = [];
            foreach ($kriteria as $k) {
                $bagian[] = '(' . angka($saw['bobot'][$k['id']]) . ' × ' . angka($saw['normalisasi'][$a['id']][$k['id']]) . ')';
            } ?>
            <tr><td><?= e($a['kode']) ?> - <?= e($a['nama']) ?></td>
                <td class="small"><?= implode(' + ', $bagian) ?></td>
                <td><b><?= angka($saw['preferensi'][$a['id']]) ?></b></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="hasil.php" class="btn btn-primary">🏆 Lihat Hasil Ranking</a>
    <a href="premium.php?fitur=Cetak+Laporan+PDF" class="btn btn-locked">🖨️ Cetak Perhitungan 🔒</a>
</div>
<?php endif;
require 'layout/footer.php'; ?>
