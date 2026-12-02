<?php
require 'config.php';
cek_login();

$jumlah = (int)$pdo->query('SELECT COUNT(*) FROM kriteria')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        if ($jumlah >= DEMO_MAX_KRITERIA) {
            redirect('kriteria.php', pesan_limit('kriteria', DEMO_MAX_KRITERIA), 'warning');
        }
        $kode = strtoupper(trim($_POST['kode']));
        $nama = trim($_POST['nama']);
        $bobot = (float)$_POST['bobot'];
        $jenis = $_POST['jenis'] === 'cost' ? 'cost' : 'benefit';

        if ($kode === '' || $nama === '' || $bobot <= 0) {
            redirect('kriteria.php', 'Semua field wajib diisi dan bobot harus lebih dari 0.', 'danger');
        }
        $cek = $pdo->prepare('SELECT COUNT(*) FROM kriteria WHERE kode = ?');
        $cek->execute([$kode]);
        if ($cek->fetchColumn()) {
            redirect('kriteria.php', 'Kode kriteria sudah digunakan.', 'danger');
        }
        $pdo->prepare('INSERT INTO kriteria (kode, nama, bobot, jenis) VALUES (?,?,?,?)')
            ->execute([$kode, $nama, $bobot, $jenis]);
        redirect('kriteria.php', 'Kriteria berhasil ditambahkan.');
    }

    if ($aksi === 'hapus') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM penilaian WHERE kriteria_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM kriteria WHERE id = ?')->execute([$id]);
        redirect('kriteria.php', 'Kriteria berhasil dihapus.');
    }
}

$kriteria = get_kriteria($pdo);
$total = array_sum(array_column($kriteria, 'bobot'));

$judul = 'Data Kriteria';
require 'layout/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Daftar Kriteria <span class="pill"><?= count($kriteria) ?> / <?= DEMO_MAX_KRITERIA ?></span></h3>
    </div>
    <table>
        <thead>
        <tr><th>Kode</th><th>Nama Kriteria</th><th>Bobot</th><th>Bobot Ternormalisasi</th><th>Jenis</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($kriteria as $k): ?>
            <tr>
                <td><b><?= e($k['kode']) ?></b></td>
                <td><?= e($k['nama']) ?></td>
                <td><?= angka($k['bobot'], 2) ?></td>
                <td><?= $total > 0 ? angka($k['bobot'] / $total) : 0 ?></td>
                <td><span class="tag tag-<?= e($k['jenis']) ?>"><?= ucfirst(e($k['jenis'])) ?></span></td>
                <td class="aksi">
                    <a href="premium.php?fitur=Edit+Data" class="btn btn-sm btn-locked">Edit 🔒</a>
                    <form method="post" onsubmit="return confirm('Hapus kriteria ini beserta nilainya?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$kriteria): ?><tr><td colspan="6" class="center muted">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
        <tfoot><tr><th colspan="2">Total Bobot</th><th><?= angka($total, 2) ?></th><th>1</th><th colspan="2"></th></tr></tfoot>
    </table>
</div>

<div class="card">
    <h3>Tambah Kriteria</h3>
    <?php if (count($kriteria) >= DEMO_MAX_KRITERIA): ?>
        <div class="alert alert-warning"><?= pesan_limit('kriteria', DEMO_MAX_KRITERIA) ?></div>
    <?php else: ?>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <div><label>Kode</label><input name="kode" placeholder="C5" required></div>
            <div><label>Nama Kriteria</label><input name="nama" required></div>
            <div><label>Bobot</label><input type="number" step="0.01" min="0.01" name="bobot" required></div>
            <div><label>Jenis</label>
                <select name="jenis"><option value="benefit">Benefit</option><option value="cost">Cost</option></select>
            </div>
            <div><button class="btn btn-primary">Simpan</button></div>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
