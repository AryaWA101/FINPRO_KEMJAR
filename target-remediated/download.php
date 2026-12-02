<?php
/**
 * Handler Pengiriman Berkas Aman (Safe File Serving)
 * Mencegah akses langsung ke folder penyimpanan & memaksa Content-Type terverifikasi.
 */

declare(strict_types=1);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Content-Security-Policy: sandbox;');

$fileId = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';

// Validasi format nama file ketat: hanya 32 karakter hex + ekstensi yang diizinkan
if (!preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|pdf)$/', $fileId)) {
    http_response_code(400);
    exit('Parameter berkas tidak valid.');
}

$storageDir = realpath(__DIR__ . '/uploads_private');
if ($storageDir === false) {
    http_response_code(404);
    exit('Direktori penyimpanan tidak tersedia.');
}

$targetFile = realpath($storageDir . DIRECTORY_SEPARATOR . $fileId);

// Pastikan path hasil resolve berada strictly di dalam $storageDir (anti path traversal)
if ($targetFile === false || strpos($targetFile, $storageDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($targetFile)) {
    http_response_code(404);
    exit('Berkas tidak ditemukan.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($targetFile);

$allowedMimes = [
    'image/jpeg',
    'image/png',
    'application/pdf',
];

if (!in_array($mimeType, $allowedMimes, true)) {
    http_response_code(403);
    exit('Tipe berkas tidak diizinkan untuk ditampilkan.');
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . (string) filesize($targetFile));
header('Content-Disposition: inline; filename="' . $fileId . '"');
readfile($targetFile);
exit;
