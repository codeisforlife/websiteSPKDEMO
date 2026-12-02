<?php

function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function cek_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function redirect($url, $pesan = null, $tipe = 'success')
{
    if ($pesan) {
        $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
    }
    header('Location: ' . $url);
    exit;
}

function flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($f['tipe']) . '">' . $f['pesan'] . '</div>';
    }
    return '';
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function cek_csrf()
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
        die('Token tidak valid. Silakan muat ulang halaman.');
    }
}

function link_wa($pesan = 'Halo SUKIDEV, saya mau unlock versi full aplikasi SPK Metode SAW')
{
    return 'https://wa.me/' . SUKIDEV_WA . '?text=' . rawurlencode($pesan);
}

/** Link menu yang dikunci di versi demo */
function menu_terkunci($label, $fitur)
{
    return '<a href="premium.php?fitur=' . urlencode($fitur) . '" class="locked">' . e($label) . ' <span class="lock">🔒</span></a>';
}

function pesan_limit($jenis, $max)
{
    return "Versi DEMO hanya bisa menyimpan maksimal <b>$max $jenis</b>. " .
        '<a href="' . link_wa() . '" target="_blank">Hubungi SUKIDEV</a> untuk unlock tanpa batas.';
}

/* ================== DATA ================== */

function get_kriteria($pdo)
{
    return $pdo->query('SELECT * FROM kriteria ORDER BY kode')->fetchAll();
}

function get_alternatif($pdo)
{
    return $pdo->query('SELECT * FROM alternatif ORDER BY kode')->fetchAll();
}

/** Matriks nilai [alternatif_id][kriteria_id] => nilai */
function get_matriks($pdo)
{
    $m = [];
    foreach ($pdo->query('SELECT * FROM penilaian') as $row) {
        $m[$row['alternatif_id']][$row['kriteria_id']] = (float)$row['nilai'];
    }
    return $m;
}

/* ================== PERHITUNGAN SAW ================== */
/**
 * Langkah metode SAW:
 * 1. Normalisasi bobot  : w_j = bobot_j / Σ bobot
 * 2. Normalisasi matriks: benefit -> r_ij = x_ij / max(x_j)
 *                         cost    -> r_ij = min(x_j) / x_ij
 * 3. Nilai preferensi   : V_i = Σ (w_j * r_ij)
 * 4. Perangkingan       : urutkan V_i dari yang terbesar
 */
function hitung_saw($kriteria, $alternatif, $matriks)
{
    $hasil = ['lengkap' => true, 'bobot' => [], 'minmax' => [], 'normalisasi' => [], 'preferensi' => [], 'ranking' => []];

    // Cek kelengkapan data
    foreach ($alternatif as $a) {
        foreach ($kriteria as $k) {
            if (!isset($matriks[$a['id']][$k['id']])) {
                $hasil['lengkap'] = false;
                return $hasil;
            }
        }
    }
    if (!$kriteria || !$alternatif) {
        $hasil['lengkap'] = false;
        return $hasil;
    }

    // 1. Normalisasi bobot
    $total_bobot = array_sum(array_column($kriteria, 'bobot'));
    foreach ($kriteria as $k) {
        $hasil['bobot'][$k['id']] = $total_bobot > 0 ? $k['bobot'] / $total_bobot : 0;
    }

    // 2. Nilai max / min tiap kriteria
    foreach ($kriteria as $k) {
        $kolom = [];
        foreach ($alternatif as $a) {
            $kolom[] = $matriks[$a['id']][$k['id']];
        }
        $hasil['minmax'][$k['id']] = ['max' => max($kolom), 'min' => min($kolom)];
    }

    // 3. Normalisasi matriks R & nilai preferensi V
    foreach ($alternatif as $a) {
        $v = 0;
        foreach ($kriteria as $k) {
            $x = $matriks[$a['id']][$k['id']];
            $mm = $hasil['minmax'][$k['id']];
            if ($k['jenis'] === 'benefit') {
                $r = $mm['max'] != 0 ? $x / $mm['max'] : 0;
            } else {
                $r = $x != 0 ? $mm['min'] / $x : 0;
            }
            $hasil['normalisasi'][$a['id']][$k['id']] = $r;
            $v += $hasil['bobot'][$k['id']] * $r;
        }
        $hasil['preferensi'][$a['id']] = $v;
    }

    // 4. Ranking
    $rank = [];
    foreach ($alternatif as $a) {
        $rank[] = $a + ['nilai_v' => $hasil['preferensi'][$a['id']]];
    }
    usort($rank, fn($x, $y) => $y['nilai_v'] <=> $x['nilai_v']);
    $hasil['ranking'] = $rank;

    return $hasil;
}

function angka($n, $d = 4)
{
    return rtrim(rtrim(number_format($n, $d, ',', '.'), '0'), ',');
}
