<?php
/**
 * Portal Ringkasan Akademik & Verifikasi Berkas Nilai (Versi Pasca-Remediasi / Aman)
 * Proyek Akhir Keamanan Jaringan - Topik B1 (Mitigasi LFI & Insecure File Upload)
 */

declare(strict_types=1);

// Header keamanan HTTP (Defense in Depth)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// REMEDIASI LFI:
// Gunakan strict allowlist yang memetakan kunci singkat ke path absolut internal.
// Input pengguna TIDAK PERNAH diteruskan langsung ke include()/require().
$allowedPages = [
    'ringkasan' => __DIR__ . '/pages/ringkasan.php',
    'unggah'    => __DIR__ . '/pages/unggah.php',
    'panduan'   => __DIR__ . '/pages/panduan.php',
];

$requestedPage = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : 'ringkasan';
$isValidPage = array_key_exists($requestedPage, $allowedPages);

if (!$isValidPage) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Akademik Mahasiswa - Ringkasan &amp; Verifikasi Nilai (Aman)</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <h1>SIAK-Mini | Portal Ringkasan Akademik</h1>
                <p>Sistem Verifikasi Ringkasan Nilai &amp; Dokumen Kemahasiswaan (Hardened)</p>
            </div>
            <span class="badge-env">Mode: Pasca-Remediasi (Aman)</span>
        </div>
    </header>

    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="index.php?page=ringkasan" class="<?= $requestedPage === 'ringkasan' ? 'active' : '' ?>">
                Ringkasan Nilai
            </a>
            <a href="index.php?page=unggah" class="<?= $requestedPage === 'unggah' ? 'active' : '' ?>">
                Unggah Bukti Nilai
            </a>
            <a href="index.php?page=panduan" class="<?= $requestedPage === 'panduan' ? 'active' : '' ?>">
                Panduan Verifikasi
            </a>
        </div>
    </nav>

    <main class="container">
        <?php
        if ($isValidPage) {
            require $allowedPages[$requestedPage];
        } else {
            echo '<div class="card"><div class="alert alert-error"><strong>404 - Permintaan Ditolak:</strong> Halaman yang diminta tidak valid atau tidak termasuk dalam daftar yang diizinkan.</div></div>';
        }
        ?>
    </main>

    <footer class="footer">
        Portal Ringkasan Akademik (Versi Terproteksi) &mdash; Proyek Akhir Praktikum Keamanan Jaringan 2026
    </footer>
</body>
</html>
