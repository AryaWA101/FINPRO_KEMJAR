<?php
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'ringkasan.php') {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}

$courses = [
    ['kode' => 'ENEE604015', 'nama' => 'Keamanan Jaringan Komputer', 'sks' => 3, 'nilai' => 'A', 'bobot' => '4.00', 'term' => '2026/2027-1'],
    ['kode' => 'ENEE604016', 'nama' => 'Praktikum Keamanan Jaringan', 'sks' => 1, 'nilai' => 'A', 'bobot' => '4.00', 'term' => '2026/2027-1'],
    ['kode' => 'ENEE603012', 'nama' => 'Jaringan Komputer Lanjut', 'sks' => 3, 'nilai' => 'A-', 'bobot' => '3.70', 'term' => '2026/2027-1'],
    ['kode' => 'ENEE603018', 'nama' => 'Sistem Operasi', 'sks' => 3, 'nilai' => 'A', 'bobot' => '4.00', 'term' => '2026/2027-1'],
    ['kode' => 'ENEE603021', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'nilai' => 'B+', 'bobot' => '3.30', 'term' => '2026/2027-1'],
    ['kode' => 'ENEE603025', 'nama' => 'Arsitektur Komputer', 'sks' => 3, 'nilai' => 'A-', 'bobot' => '3.70', 'term' => '2026/2027-1'],
];
?>

<div class="card">
    <h2>Identitas Akademik Mahasiswa (Data Dummy)</h2>
    <div class="student-meta">
        <div class="meta-item">
            <div class="label">Nama Mahasiswa</div>
            <div class="value">Budi Santoso</div>
        </div>
        <div class="meta-item">
            <div class="label">NPM</div>
            <div class="value">2306123456</div>
        </div>
        <div class="meta-item">
            <div class="label">Program Studi</div>
            <div class="value">Teknik Komputer - FTUI</div>
        </div>
        <div class="meta-item">
            <div class="label">Status Akademik</div>
            <div class="value">Aktif (Semester 5)</div>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-label">IP Kumulatif (IPK)</div>
        <div class="stat-value">3.79</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">IP Semester Terakhir (IPS)</div>
        <div class="stat-value">3.76</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total SKS Lulus</div>
        <div class="stat-value">94</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">SKS Semester Berjalan</div>
        <div class="stat-value">16</div>
    </div>
</div>

<div class="card">
    <h2>Ringkasan Nilai Mata Kuliah Terbaru</h2>
    <p class="help-text">
        Untuk keperluan verifikasi beasiswa atau asisten laboratorium, mahasiswa dapat mengunggah tangkapan layar (screenshot) atau dokumen ringkasan nilai pada menu <strong>Unggah Bukti Nilai</strong>.
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>Term</th>
                <th>SKS</th>
                <th>Nilai Huruf</th>
                <th>Bobot</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $mk): ?>
                <tr>
                    <td><?= htmlspecialchars($mk['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($mk['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($mk['term'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$mk['sks'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="grade-badge"><?= htmlspecialchars($mk['nilai'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars($mk['bobot'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
