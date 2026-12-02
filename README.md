# FINPRO_KEMJAR — SIAK-Mini (Topik B1)

Repositori ini berisi aplikasi web target buatan sendiri (**SIAK-Mini — Portal Ringkasan Akademik & Verifikasi Berkas Nilai**) beserta versi pasca-remediasinya untuk **Proyek Akhir Praktikum Keamanan Jaringan Komputer 2026**, Departemen Teknik Elektro, Fakultas Teknik Universitas Indonesia.

Topik yang dibahas pada proyek ini adalah **Topik B1**:
1. **Insecure File Upload** (`CWE-434`)
2. **Local File Inclusion / LFI** (`CWE-98` / `CWE-22`)

> [!CAUTION]
> Direktori `target-vulnerable/` sengaja dirancang mengandung celah keamanan untuk kebutuhan pengujian lokal (*penetration testing lab*). **Jangan pernah men-deploy versi rentan ke server publik atau internet.**

---

## Ringkasan Aplikasi

**SIAK-Mini** mensimulasikan portal akademik sederhana yang memiliki tiga halaman utama:
- **Ringkasan Nilai** — Menampilkan data dummy identitas mahasiswa, IPK, IPS, SKS, dan tabel nilai mata kuliah.
- **Unggah Bukti Nilai** — Formulir unggah dokumen/tangkapan layar ringkasan nilai serta daftar berkas yang telah diunggah.
- **Panduan Verifikasi** — Informasi singkat mengenai tata cara penggunaan portal.

---

## Struktur Repositori

```text
FINPRO_KEMJAR/
├── docker-compose.yml            # Menjalankan versi vulnerable (8081) & remediated (8082)
├── README.md                     # Dokumentasi repositori
├── .gitignore                    # Pengecualian file unggahan uji & file sementara
├── target-vulnerable/            # Target uji awal (pra-remediasi)
│   ├── Dockerfile
│   ├── index.php                 # Router dinamis (?page=) tanpa allowlist (LFI)
│   ├── assets/style.css
│   ├── pages/
│   │   ├── ringkasan.php
│   │   ├── unggah.php            # Modul unggah tanpa validasi (Insecure File Upload)
│   │   └── panduan.php
│   └── uploads/
└── target-remediated/            # Versi aman (pasca-remediasi)
    ├── Dockerfile                # Hardening PHP & Apache
    ├── index.php                 # Strict allowlist routing, security headers, CSRF token
    ├── download.php              # Safe file serving (regex ID, realpath check, nosniff, CSP sandbox)
    ├── assets/style.css
    ├── pages/
    │   ├── ringkasan.php
    │   ├── unggah.php            # Validasi ekstensi, finfo MIME/magic bytes, random filename
    │   └── panduan.php
    └── uploads_private/
        └── .htaccess             # Blokir akses langsung, directory listing, & eksekusi PHP
```

---

## Ringkasan Kerentanan & Remediasi

| ID | Kerentanan | Kondisi Pra-Remediasi (`target-vulnerable/`) | Perbaikan Pasca-Remediasi (`target-remediated/`) |
| :--- | :--- | :--- | :--- |
| **VULN-01** | **Insecure File Upload** (`CWE-434`) | Tidak ada validasi ekstensi, MIME type, ukuran berkas, atau pengacakan nama; berkas disimpan langsung di `uploads/` yang dapat diakses & dieksekusi web server. | *Strict allowlist* ekstensi (`.jpg`, `.jpeg`, `.png`, `.pdf`), validasi *MIME type* & *magic bytes* (`finfo`, `getimagesize`, header `%PDF-`), batas ukuran 2 MB, nama berkas acak (`random_bytes`), proteksi CSRF, isolasi di `uploads_private/` (`.htaccess` `Require all denied` + `php_flag engine off`), dan penyajian via `download.php` (`nosniff`, `Content-Security-Policy: sandbox;`). |
| **VULN-02** | **Local File Inclusion** (`CWE-98` / `CWE-22`) | Parameter query `$_GET['page']` diteruskan langsung ke `include()` tanpa sanitasi maupun daftar halaman yang diizinkan. | *Strict allowlist* statis (`ringkasan`, `unggah`, `panduan`) yang dipetakan ke path absolut internal, respons HTTP `404` generik untuk input tidak valid, *HTTP security headers*, serta *hardening* konfigurasi PHP (`open_basedir = /var/www/html:/tmp`, `allow_url_include = Off`, `expose_php = Off`) & Apache (`ServerTokens Prod`, `ServerSignature Off`, `Options -Indexes` global via `zz-security-hardening.conf`). |

---

## Cara Menjalankan Secara Lokal

### Opsi 1 — Menggunakan Docker Compose (Direkomendasikan)

Prasyarat: [Docker](https://www.docker.com/) dan Docker Compose terpasang.

```bash
# 1. Clone repositori
git clone https://github.com/AryaWA101/FINPRO_KEMJAR.git
cd FINPRO_KEMJAR

# 2. Bangun dan jalankan kedua container
docker compose up -d --build
```

Akses aplikasi melalui browser:
- **Target Pra-Remediasi (Vulnerable):** `http://localhost:8081`
- **Target Pasca-Remediasi (Remediated):** `http://localhost:8082`

Untuk menghentikan container:
```bash
docker compose down
```

### Opsi 2 — Menggunakan XAMPP / Apache + PHP 8.2 Lokal

1. Pastikan Apache dan PHP 8.2 (dengan ekstensi `fileinfo` aktif di `php.ini`) sudah terpasang.
2. Salin direktori `target-vulnerable/` dan `target-remediated/` ke dalam webroot Apache (misalnya `C:\xampp\htdocs\`).
3. Jalankan layanan **Apache**, lalu buka melalui browser:
   - `http://localhost/target-vulnerable/index.php`
   - `http://localhost/target-remediated/index.php`

---

## Metodologi Pengujian (SOP Praktikum)

Pengujian dan dokumentasi proyek mengikuti lima tahapan standar:
1. **Target Creation** — Pembuatan aplikasi web target lokal secara mandiri.
2. **Enumeration** — Pemetaan port, layanan, *stack* teknologi, HTTP headers, dan titik masuk aplikasi.
3. **Exploitation** — Pengujian dan pembuktian kerentanan *Insecure File Upload* serta *Local File Inclusion*.
4. **Remediation** — Implementasi perbaikan kode aplikasi dan *hardening* konfigurasi server sesuai prinsip *Defense in Depth* (OWASP).
5. **Proof** — Pengujian ulang terhadap versi pasca-remediasi untuk memverifikasi bahwa kedua kerentanan telah tertutup.

---

## Anggota Kelompok

| Nama | NPM |
| :--- | :--- |
| `Arya Wibawa Atmanegara` | `2406420431` |
| `Valiant Joshua` | `2406352153` |
