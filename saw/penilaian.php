<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $del = $pdo->prepare('DELETE FROM penilaian WHERE alternatif_id = ? AND kriteria_id = ?');
    $ins = $pdo->prepare('INSERT INTO penilaian (alternatif_id, kriteria_id, nilai) VALUES (?,?,?)');

    $pdo->beginTransaction();
    foreach ($_POST['nilai'] ?? [] as $alt_id => $baris) {
        foreach ($baris as $krit_id => $nilai) {
            $nilai = str_replace(',', '.', trim($nilai));
            if ($nilai === '' || !is_numeric($nilai)) continue;
            $del->execute([(int)$alt_id, (int)$krit_id]);
            $ins->execute([(int)$alt_id, (int)$krit_id, (float)$nilai]);
        }
    }
    $pdo->commit();
    redirect('penilaian.php', 'Penilaian berhasil disimpan. Lihat <a href="perhitungan.php">perhitungan SAW</a>.');
}

$matriks = get_matriks($pdo);

$judul = 'Penilaian Alternatif';
require 'layout/header.php';
?>
<div class="card">
    <h3>Matriks Keputusan (X)</h3>
    <p class="muted">Isi nilai setiap alternatif pada setiap kriteria. Gunakan titik atau koma untuk desimal.</p>
    <?php if (!$kriteria || !$alternatif): ?>
        <div class="alert alert-warning">Tambahkan data kriteria dan alternatif terlebih dahulu.</div>
    <?php else: ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="table-scroll">
                <table>
                    <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th><?= e($k['kode']) ?><br><small><?= e($k['nama']) ?> (<?= e($k['jenis']) ?>)</small></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($alternatif as $a): ?>
                        <tr>
                            <td><b><?= e($a['kode']) ?></b> - <?= e($a['nama']) ?></td>
                            <?php foreach ($kriteria as $k): ?>
                                <td><input class="in-nilai" type="text" inputmode="decimal" required
                                           name="nilai[<?= $a['id'] ?>][<?= $k['id'] ?>]"
                                           value="<?= isset($matriks[$a['id']][$k['id']]) ? e($matriks[$a['id']][$k['id']] + 0) : '' ?>"></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary">💾 Simpan Penilaian</button>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
