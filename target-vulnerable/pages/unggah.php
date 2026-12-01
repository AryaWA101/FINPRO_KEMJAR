<?php
$uploadDir = __DIR__ . '/../uploads/';
$metaFile = $uploadDir . 'metadata.json';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$records = [];
if (file_exists($metaFile)) {
    $decoded = json_decode(file_get_contents($metaFile), true);
    if (is_array($decoded)) {
        $records = $decoded;
    }
}

$feedback = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['berkas_nilai'])) {
    $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : 'Bukti Ringkasan Nilai';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : 'Screenshot Ringkasan SIAK';

    // KERENTANAN (Insecure File Upload):
    // 1. Tidak ada validasi ekstensi file (allowlist).
    // 2. Tidak ada validasi MIME type / magic bytes di sisi server.
    // 3. Tidak ada pembatasan ukuran file maupun pengacakan nama file.
    // 4. File disimpan langsung ke folder uploads/ yang dapat diakses & dieksekusi server web.
    $fileName = basename($_FILES['berkas_nilai']['name']);
    $targetPath = $uploadDir . $fileName;

    if (!empty($fileName) && move_uploaded_file($_FILES['berkas_nilai']['tmp_name'], $targetPath)) {
        $records[] = [
            'filename'   => $fileName,
            'kategori'   => $kategori,
            'keterangan' => $keterangan !== '' ? $keterangan : 'Bukti Ringkasan Nilai',
            'uploaded_at'=> date('Y-m-d H:i:s'),
        ];
        file_put_contents($metaFile, json_encode($records, JSON_PRETTY_PRINT));
        $feedback = [
            'type' => 'success',
            'msg'  => 'Berkas "' . htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') . '" berhasil diunggah ke folder uploads/.'
        ];
    } else {
        $feedback = [
            'type' => 'error',
            'msg'  => 'Gagal mengunggah berkas. Pastikan file telah dipilih.'
        ];
    }
}
?>

<div class="card">
    <h2>Unggah Dokumen / Screenshot Ringkasan Nilai</h2>
    <p class="help-text">
        Unggah tangkapan layar ringkasan nilai SIAK atau transkrip sementara untuk verifikasi administrasi akademik.
    </p>

    <?php if ($feedback): ?>
        <div class="alert alert-<?= $feedback['type'] === 'success' ? 'success' : 'error' ?>" style="margin-top: 14px;">
            <?= $feedback['msg'] ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" style="margin-top: 16px;">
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
            <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Ringkasan Nilai Semester Gasal 2026/2027">
        </div>

        <div class="form-group">
            <label for="berkas_nilai">Pilih File Dokumen / Screenshot</label>
            <input type="file" id="berkas_nilai" name="berkas_nilai" required>
            <p class="help-text">Disarankan format gambar (.jpg, .png) atau dokumen (.pdf).</p>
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
                    <th>Nama File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_reverse($records) as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['uploaded_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['keterangan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['filename'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a class="btn btn-outline" href="uploads/<?= rawurlencode($item['filename']) ?>" target="_blank" rel="noopener">
                                Lihat Berkas
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
