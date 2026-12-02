# Project Website Skripsi SPK Metode SAW
# SPK Metode SAW — Versi DEMO (Free)

Contoh aplikasi Sistem Pendukung Keputusan (SPK) dengan metode **Simple Additive Weighting (SAW)**,
dibuat dengan **PHP Native + MySQL**. Studi kasus: **Seleksi Penerima Beasiswa**.

> ⚠️ Ini adalah **versi demo** dengan fitur terbatas.
> Untuk versi full / custom sesuai judul skripsi kamu, hubungi **SUKIDEV** — WA **0812-2737-4124**.

## Cara Instalasi (XAMPP /Laragon)
1. Copy folder `spk-saw-demo` ke `C:\xampp\htdocs\`
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih file `database.sql` → **Go**
4. Buka `http://localhost/spk-saw-demo`
5. Login: **admin** / **admin**

Jika user/password MySQL kamu berbeda, ubah di `config.php`. Butuh PHP 7.4 atau lebih baru.

## Fitur Versi Demo
- Login admin
- Data kriteria (maks. 4) & alternatif (maks. 5) — tambah & hapus
- Input penilaian (matriks keputusan)
- Perhitungan SAW langkah demi langkah (bobot, matriks X, normalisasi R, nilai V)
- Hasil perangkingan

## Fitur Terkunci 🔒 (Versi Full)
Edit data, sub kriteria, import Excel, cetak laporan PDF, export Excel, grafik,
manajemen user multi level, riwayat per periode, tanpa watermark, studi kasus sesuai skripsi.

## Rumus SAW
- Normalisasi bobot: `W_j = bobot_j / Σ bobot`
- Benefit: `r_ij = x_ij / max(x_j)`
- Cost: `r_ij = min(x_j) / x_ij`
- Nilai preferensi: `V_i = Σ (W_j × r_ij)` → V terbesar = alternatif terbaik

---
© SUKIDEV — Jasa Pembuatan Website & Program Skripsi · WA 0812-2737-4124
