<?php
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'unggah.php') {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}

$storageDir = __DIR__ . '/../uploads_private/';
$metaFile   = $storageDir . 'metadata.json';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0750, true);
}

$records = [];
if (file_exists($metaFile)) {
    $decoded = json_decode((string) file_get_contents($metaFile), true);
    if (is_array($decoded)) {
        $records = $decoded;
    }
}

$feedback = null;

// Konfigurasi validasi unggahan (OWASP File Upload Best Practices)
$maxFileSize = 2 * 1024 * 1024; // 2 MB
$allowedExtToMime = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'pdf'  => 'application/pdf',
];
$allowedCategories = [
    'Screenshot Ringkasan SIAK',
    'Transkrip Sementara',
    'IRS Semester Berjalan',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $postedToken)) {
        $feedback = ['type' => 'error', 'msg' => 'Permintaan tidak valid (CSRF token tidak cocok).'];
    } elseif (!isset($_FILES['berkas_nilai']) || !is_array($_FILES['berkas_nilai'])) {
        $feedback = ['type' => 'error', 'msg' => 'Tidak ada berkas yang dikirimkan.'];
    } elseif ($_FILES['berkas_nilai']['error'] !== UPLOAD_ERR_OK) {
        $feedback = ['type' => 'error', 'msg' => 'Terjadi kesalahan saat mengunggah berkas (kode error: ' . (int) $_FILES['berkas_nilai']['error'] . ').'];
    } else {
        $tmpPath      = $_FILES['berkas_nilai']['tmp_name'];
        $originalName = basename((string) $_FILES['berkas_nilai']['name']);
        $fileSize     = (int) $_FILES['berkas_nilai']['size'];

        // 1. Validasi ukuran file
        if ($fileSize <= 0 || $fileSize > $maxFileSize) {
            $feedback = ['type' => 'error', 'msg' => 'Ukuran berkas tidak valid atau melebihi batas maksimum 2 MB.'];
        } else {
            // 2. Tolak karakter null-byte dan validasi ekstensi dengan strict allowlist
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if (strpos($originalName, "\0") !== false || !array_key_exists($ext, $allowedExtToMime)) {
                $feedback = ['type' => 'error', 'msg' => 'Ekstensi file ditolak. Hanya berkas .jpg, .jpeg, .png, atau .pdf yang diperbolehkan.'];
            } else {
                // 3. Validasi MIME type berbasis magic bytes di sisi server (finfo)
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $detectedMime = $finfo->file($tmpPath);
                $expectedMime = $allowedExtToMime[$ext];

                $contentValid = ($detectedMime === $expectedMime);

                // 4. Validasi tambahan struktur konten file
                if ($contentValid && in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                    $imgInfo = @getimagesize($tmpPath);
                    $contentValid = ($imgInfo !== false);
                } elseif ($contentValid && $ext === 'pdf') {
                    $headerBytes = file_get_contents($tmpPath, false, null, 0, 5);
                    $contentValid = ($headerBytes === '%PDF-');
                }

                if (!$contentValid) {
                    $feedback = ['type' => 'error', 'msg' => 'Isi berkas tidak sesuai dengan format gambar/PDF yang sah. Unggahan ditolak.'];
                } else {
                    // 5. Acak nama file di disk agar tidak dapat ditebak dan bebas karakter berbahaya
                    $safeStoredName = bin2hex(random_bytes(16)) . '.' . $ext;
                    $targetPath = $storageDir . $safeStoredName;

                    $kategori = isset($_POST['kategori']) && in_array($_POST['kategori'], $allowedCategories, true)
                        ? $_POST['kategori']
                        : 'Screenshot Ringkasan SIAK';
                    $keterangan = isset($_POST['keterangan']) ? trim((string) $_POST['keterangan']) : '';
                    $keterangan = function_exists('mb_substr') ? mb_substr($keterangan, 0, 120) : substr($keterangan, 0, 120);
                    $displayOriginalName = function_exists('mb_substr') ? mb_substr($originalName, 0, 100) : substr($originalName, 0, 100);

                    if (move_uploaded_file($tmpPath, $targetPath)) {
                        chmod($targetPath, 0640);
                        $records[] = [
                            'stored_name'   => $safeStoredName,
                            'original_name' => $displayOriginalName,
                            'kategori'      => $kategori,
                            'keterangan'    => $keterangan !== '' ? $keterangan : 'Bukti Ringkasan Nilai',
                            'uploaded_at'   => date('Y-m-d H:i:s'),
                        ];
                        file_put_contents($metaFile, json_encode($records, JSON_PRETTY_PRINT), LOCK_EX);
                        $feedback = [
                            'type' => 'success',
                            'msg'  => 'Berkas berhasil diverifikasi dan disimpan secara aman.'
                        ];
                    } else {
                        $feedback = ['type' => 'error', 'msg' => 'Gagal menyimpan berkas ke penyimpanan server.'];
                    }
                }
            }
        }
    }
}
?>

<div class="card">
    <h2>Unggah Dokumen / Screenshot Ringkasan Nilai</h2>
    <p class="help-text">
        Sistem hanya menerima tangkapan layar nilai berformat <strong>.jpg, .jpeg, .png</strong> atau dokumen <strong>.pdf</strong> dengan ukuran maksimal <strong>2 MB</strong>.
    </p>

    <?php if ($feedback): ?>
        <div class="alert alert-<?= $feedback['type'] === 'success' ? 'success' : 'error' ?>" style="margin-top: 14px;">
            <?= htmlspecialchars($feedback['msg'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" style="margin-top: 16px;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="form-group">
            <label for="kategori">Jenis Berkas</label>
            <select id="kategori" name="kategori">
                <option value="Screenshot Ringkasan SIAK">Screenshot Ringkasan Nilai SIAK</option>
                <option value="Transkrip Sementara">Transkrip Nilai Sementara</option>
                <option value="IRS Semester Berjalan">IRS Semester Berjalan</option>
            </select>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan Tambahan</label>
            <input type="text" id="keterangan" name="keterangan" maxlength="120" placeholder="Contoh: Ringkasan Nilai Semester Gasal 2026/2027">
        </div>

        <div class="form-group">
            <label for="berkas_nilai">Pilih File Dokumen / Screenshot</label>
            <input type="file" id="berkas_nilai" name="berkas_nilai" accept=".jpg,.jpeg,.png,.pdf" required>
            <p class="help-text">Validasi ekstensi, tipe MIME (magic bytes), dan struktur berkas diterapkan di sisi server.</p>
        </div>

        <button type="submit" class="btn">Unggah Berkas</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Berkas Nilai yang Telah Diunggah</h2>
    <?php if (empty($records)): ?>
        <p class="help-text">Belum ada berkas yang diunggah.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Waktu Unggah</th>
                    <th>Jenis Berkas</th>
                    <th>Keterangan</th>
                    <th>Nama Berkas Asli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_reverse($records) as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['uploaded_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['keterangan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['original_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline" href="download.php?id=<?= rawurlencode($item['stored_name']) ?>" target="_blank" rel="noopener">
                                Lihat Berkas
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
