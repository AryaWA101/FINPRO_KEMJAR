<?php
/**
 * Portal Ringkasan Akademik & Verifikasi Berkas Nilai (Versi Target Uji / Vulnerable)
 * Dibuat khusus untuk Proyek Akhir Keamanan Jaringan - Topik B1 (LFI & Insecure File Upload)
 * PERINGATAN: Hanya jalankan di lingkungan lokal yang terisolasi!
 */

$page = isset($_GET['page']) ? $_GET['page'] : 'pages/ringkasan.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Akademik Mahasiswa - Ringkasan &amp; Verifikasi Nilai</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <h1>SIAK-Mini | Portal Ringkasan Akademik</h1>
                <p>Sistem Verifikasi Ringkasan Nilai &amp; Dokumen Kemahasiswaan (Lab Target)</p>
            </div>
            <span class="badge-env">Mode: Target Uji (Pra-Remediasi)</span>
        </div>
    </header>

    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="index.php?page=pages/ringkasan.php" class="<?= $page === 'pages/ringkasan.php' ? 'active' : '' ?>">
                Ringkasan Nilai
            </a>
            <a href="index.php?page=pages/unggah.php" class="<?= $page === 'pages/unggah.php' ? 'active' : '' ?>">
                Unggah Bukti Nilai
            </a>
            <a href="index.php?page=pages/panduan.php" class="<?= $page === 'pages/panduan.php' ? 'active' : '' ?>">
                Panduan Verifikasi
            </a>
        </div>
    </nav>

    <main class="container">
        <?php
        // KERENTANAN (LFI): Input pengguna pada parameter GET 'page' langsung dimasukkan
        // ke fungsi include() tanpa validasi allowlist maupun sanitasi path traversal.
        if (file_exists($page) || strpos($page, '://') !== false) {
            include($page);
        } else {
            echo '<div class="card"><div class="alert alert-error">Halaman tidak ditemukan: ' . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . '</div></div>';
        }
        ?>
    </main>

    <footer class="footer">
        Portal Ringkasan Akademik (Target Uji Lokal) &mdash; Proyek Akhir Praktikum Keamanan Jaringan 2026
    </footer>
</body>
</html>
