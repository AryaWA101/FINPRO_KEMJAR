<?php
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'panduan.php') {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}
?>
<div class="card">
    <h2>Panduan Verifikasi Ringkasan Nilai</h2>
    <p>
        Portal SIAK-Mini digunakan mahasiswa untuk memantau ringkasan IPK/IPS sementara dan mengunggah bukti tangkapan layar (screenshot) nilai untuk keperluan administrasi akademik.
    </p>

    <h3>Ketentuan Keamanan Unggah Berkas</h3>
    <ul class="guide-list">
        <li>Format berkas yang diizinkan hanya <strong>JPG, JPEG, PNG, dan PDF</strong>.</li>
        <li>Ukuran maksimum per berkas adalah <strong>2 MB</strong>.</li>
        <li>Sistem memeriksa kesesuaian ekstensi, <em>MIME type</em> berbasis konten (<em>magic bytes</em>), serta struktur berkas di sisi server.</li>
        <li>Berkas disimpan dengan nama acak pada direktori terlindungi dan hanya disajikan ulang melalui <em>handler</em> tervalidasi.</li>
    </ul>

    <div class="alert alert-success" style="margin-top: 12px;">
        Versi ini telah menerapkan remediasi terhadap kerentanan <strong>Local File Inclusion (LFI)</strong> dan <strong>Insecure File Upload</strong>.
    </div>
</div>
