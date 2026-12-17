# BLUEPRINT BERSAMA & KAMUS POLA PRAKTIKUM (L2)
## Proyek Kelompok UAS Pemrograman Web Dasar — Tirta Sentul Waterpark & Hall Cilacap

> **Tujuan Dokumen Ini:** Menjadi **satu sumber kebenaran bersama** bagi ketiga anggota kelompok (`Job 1`, `Job 2`, `Job 3`) agar struktur folder, nama tabel, nama kolom, variabel `$_SESSION`, zonasi CSS anti-konflik, dan aturan Git **100% seragam**.
>
> **Aturan Akademik Wajib:** Seluruh kode proyek ditulis secara mandiri oleh mahasiswa. Dokumen ini dan panduan per-job memakai level **L2 (*Blueprint + Pseudocode* + Kamus Pola Generik)** — **bukan kode jadi siap salin** — agar setiap anggota benar-benar paham baris demi baris saat demo dan *live coding* di depan dosen.

---

## 1. DNA Proyek & Ketentuan Penilaian

- **Repositori GitHub Resmi:** `https://github.com/nkeman200-netizen/tirta-sentul-uas.git` *(folder `panduan/` di-push lebih awal sebelum Epik 0 agar seluruh tim dapat langsung membacanya).*
- **Studi Kasus:** Sistem Pemesanan Tiket & Pengelolaan Konten *Tirta Sentul Waterpark & Hall Cilacap* (pengembangan lanjutan dari proyek UTS).
- **Teknologi:** HTML5, CSS3 Murni (melanjutkan `assets/css/style.css` UTS + `assets/css/transaksi.css` + CSS admin zonasi), JavaScript Vanilla (`assets/js/script.js`), PHP Native, MySQL (**MySQLi Prosedural** dengan `mysqli_prepare()` & `password_hash()`).
- **3 Fungsi Tambahan (Mintakan ACC Dosen):** `$_FILES` / `move_uploaded_file()` (upload foto CMS), `date()` / `strtotime()` (auto Weekday/Weekend & tiket 1 hari), dan `cURL` (khusus Job 1 — Midtrans Sandbox).
- **Pemisahan Akses (`3A`):**
  - **Wilayah Publik (Root):** Dapat diakses pengunjung tanpa login (`index.php`, `tentang.php`, `fasilitas.php`, `pesan_tiket.php`, `bayar.php`, `tiket.php`). **Tidak ada tautan Login Petugas di footer publik** (petugas langsung membuka `/admin/login.php`).
  - **Wilayah Internal (`/admin/`):** 100% halaman selain `login.php` **wajib memanggil `cek_session.php` di baris pertama** sehingga mustahil diakses sebelum login.
- **Target Rubrik Penilaian:**
  - Fungsionalitas Fitur (35%) • Rancangan Database (15%) • Tampilan & JS (10%) • **Kolaborasi GitHub Individu — minimal 10 commit bermakna (15%)** • **Presentasi & Pemahaman Individu (20%)** • README & Laporan PDF (5%).
- **Batas Pengumpulan:** 3 Januari 2026.

---

## 2. Pembagian PIC (Model `R1`) & Zonasi File Anti-Konflik Git

Model **`R1`** menempatkan fondasi, seluruh mesin transaksi (Online Midtrans + Walk-in Multi-Item), dan kerangka global di **Job 1**, sementara **Job 2** dan **Job 3** dibagi rata dengan tingkat kesulitan ramah mahasiswa basic dan **0% tabrakan file**.

| Paket Job | Nama Anggota (PIC) | Branch Git Utama | Target Commit | Fokus Utama |
| :--- | :--- | :--- | :---: | :--- |
| **Job 1** *(Core & Berat)* | `[Isi Nama PIC Job 1]` | `feat/job1-fondasi` ➔ `feat/job1-transaksi-midtrans` | **16 commit** | Fondasi Repo, DB `.sql`, Layout & CSS Global Admin, Guest Checkout Midtrans Sandbox, E-Ticket, Verifikasi Kode, & Transaksi Walk-in Multi-Item |
| **Job 2** *(Rata & Ramah)* | `[Isi Nama PIC Job 2]` | `feat/job2-auth` ➔ `feat/job2-dashboard-riwayat` | **11 commit** | Login/Logout/`cek_session.php`, Dashboard Harian, Riwayat `LEFT JOIN` + Cari & Filter Tanggal, Detail `JOIN` 4 Tabel, & Cetak Struk |
| **Job 3** *(Rata & Ramah)* | `[Isi Nama PIC Job 3]` | `feat/job3-master-cms-publik` | **13 commit** | Header/Footer Publik, CRUD Master Layanan (`D1-A`), CMS Fasilitas Upload Foto & Pengaturan Situs, & Upgrade Etalase Publik UTS |

### Prinsip Zonasi CSS Admin (0% Konflik & Alur Natural HTML ➔ CSS!)
- **`admin/assets/admin.css` (Layout Shell Global — Milik Job 1 di Epik 0):** Hanya berisi kerangka layout bersama yang langsung dipakai oleh `header_admin.php` & `footer_admin.php` (`*` reset, `:root`, `body`, `.admin-wrapper`, `.admin-sidebar`, `.sidebar-*`, `.admin-main`, `.admin-topbar`, `.admin-user-info`, serta `@media` responsifnya). Setelah Epik 0 di-merge ke `main`, **Job 2 dan Job 3 tidak mengedit `admin.css`**.
- **`admin/assets/job1.css`, `job2.css`, `job3.css` (Zonasi Komponen per Anggota):** Ketiga file kosong ini disiapkan Job 1 di Epik 0 dan sudah langsung di-`<link>` di `admin/layout/header_admin.php`. Mengikuti alur natural **HTML dulu ➔ lalu CSS**, setiap anggota baru menuliskan CSS komponen (card, tabel, form, tombol, alert, badge, dll.) **persis ketika halaman HTML-nya dibuat** di file `jobX.css` miliknya! *(Opsional di Epik 3: komponen yang kembar antar-job bisa dirapikan ke `admin.css` lewat 1 commit refactor akhir.)*

### Peta Struktur Folder Proyek

```text
sentul-uas/
├── .gitignore                        [Job 1] -> wajib abaikan config/midtrans.php
├── README.md                         [Bersama di Epik 3]
├── index.php                         [Job 3] -> Beranda dinamis
├── tentang.php                       [Job 3] -> Tentang Kami (statis, include header/footer)
├── fasilitas.php                     [Job 3] -> Katalog fasilitas + daftar harga dari DB
├── pesan_tiket.php                   [Job 1] -> Form Guest Checkout (auto Weekday/Weekend)
├── proses_pesan.php                  [Job 1] -> Validasi server & simpan pesanan online
├── bayar.php                         [Job 1] -> Popup Midtrans Sandbox Snap
├── proses_verifikasi_bayar.php       [Job 1] -> Verifikasi status server-side & terbit kode tiket
├── tiket.php                         [Job 1] -> Kartu E-Ticket 1-hari & cetak PDF
│
├── assets/
│   ├── css/
│   │   ├── style.css                 [Job 1 migrasi UTS, Job 3 tambah style kecil jika perlu]
│   │   └── transaksi.css             [Job 1] -> CSS halaman publik pesan_tiket, bayar, & tiket
│   ├── js/
│   │   └── script.js                 [Job 1 migrasi UTS, Job 3 ubah default ke index.php]
│   └── images/
│       ├── (file gambar UTS)         [Job 1 migrasi UTS]
│       └── fasilitas/                [Job 3] -> folder tujuan upload foto CMS (beri .gitkeep)
│
├── config/
│   ├── koneksi.php                   [Job 1] -> menyediakan variabel $conn
│   ├── midtrans.example.php          [Job 1] -> contoh placeholder key (aman di-commit)
│   ├── midtrans_helper.php           [Job 1] -> fungsi cURL Snap Token & Cek Status
│   └── midtrans.php                  [Job 1] -> key Sandbox asli lokal (DIABAIKAN Git!)
│
├── database/
│   └── db_tirta_sentul.sql           [Job 1] -> 6 tabel + PK/FK + data awal (seed)
│
├── includes/
│   ├── header.php                    [Job 3] -> header publik dinamis (tanpa link login)
│   └── footer.php                    [Job 3] -> footer publik dinamis (info dari tabel pengaturan)
│
└── admin/
    ├── assets/
    │   ├── admin.css                 [Job 1 di Epik 0] -> CSS layout shell global panel admin (sidebar & topbar)
    │   ├── job1.css                  [Job 1] -> CSS komponen halaman verifikasi & walk-in
    │   ├── job2.css                  [Job 2] -> CSS komponen login, dashboard, riwayat, & @media print struk
    │   └── job3.css                  [Job 3] -> CSS komponen layanan, thumbnail fasilitas, & form CMS
    ├── layout/
    │   ├── header_admin.php          [Job 1 di Epik 0] -> sidebar & header panel admin
    │   └── footer_admin.php          [Job 1 di Epik 0] -> penutup layout panel admin
    ├── cek_session.php               [Job 2] -> pengunci wajib semua halaman admin
    ├── login.php                     [Job 2] -> pintu masuk tunggal admin
    ├── logout.php                    [Job 2] -> hapus session & redirect ke login.php
    ├── dashboard.php                 [Job 2] -> ringkasan angka hari ini & 5 transaksi terbaru
    ├── verifikasi.php                [Job 1] -> cek & redeem kode tiket online di loket
    ├── pengaturan.php                [Job 3] -> CMS 1 halaman (jam buka, alamat, WA, maps)
    ├── transaksi/
    │   ├── tambah.php                [Job 1] -> Form Walk-in multi-item (JS subtotal)
    │   ├── proses_tambah.php         [Job 1] -> Simpan Walk-in ke transaksi + detail_transaksi
    │   ├── index.php                 [Job 2] -> Riwayat transaksi + cari + filter tanggal
    │   └── detail.php                [Job 2] -> Detail JOIN 4 tabel + cetak struk
    ├── layanan/
    │   ├── index.php                 [Job 3] -> Daftar Master Layanan
    │   ├── tambah.php                [Job 3] -> Tambah Layanan
    │   ├── edit.php                  [Job 3] -> Edit Layanan & ubah status Aktif/Nonaktif
    │   └── hapus.php                 [Job 3] -> Hapus aman (cek relasi FK detail_transaksi)
    └── fasilitas/
        ├── index.php                 [Job 3] -> Daftar CMS Fasilitas
        ├── tambah.php                [Job 3] -> Tambah Fasilitas + upload foto $_FILES
        ├── edit.php                  [Job 3] -> Edit Fasilitas (jaga foto lama jika tidak ganti)
        └── hapus.php                 [Job 3] -> Hapus Fasilitas + hapus file gambar terkait
```

---

## 3. Urutan Sinkronisasi 3 Anggota (1 Gerbang Tunggu Saja!)

1. **Gerbang Tunggal — Job 1 Merge PR #1 (`Epik 0`):** Job 1 menyiapkan repo, aset UTS, `database/db_tirta_sentul.sql`, `config/koneksi.php`, `admin/layout/header_admin.php` & `footer_admin.php`, placeholder awal `admin/cek_session.php` sementara (yang segera diisi logika autentikasi sungguhan oleh Job 2!), lalu `admin/assets/admin.css` (Layout Shell) & 3 file kosong `job1/2/3.css`.
2. **Fase Paralel Penuh (Langsung Bareng!):** Begitu PR #1 Job 1 masuk `main`, **Job 2 dan Job 3 langsung `git clone` dan jalan bersamaan** di hari yang sama tanpa saling menunggu!
   - *(Tip praktis: begitu Job 2 selesai Commit #1–#3 yaitu Login/Logout/`cek_session.php` sungguhan, Job 2 langsung merge PR #1 Auth ke `main` agar Job 1 & Job 3 bisa menguji proteksi session sungguhan dengan 1 perintah `git pull origin main`.)*
3. **Integrasi Akhir (`Epik 3`):** Seluruh PR di-merge ke `main`, lakukan uji coba lintas modul (ubah harga di Job 3 ➔ pesan online & walk-in di Job 1 ➔ cek riwayat, filter, & cetak struk di Job 2), lalu ekspor final `.sql`, `README.md`, dan Laporan PDF.

---

## 4. Kontrak Skema Database (`db_tirta_sentul`)

Semua anggota **WAJIB** menggunakan persis nama database, nama tabel, nama kolom, dan nilai `ENUM` berikut:

### Tabel 1: `users` (Akun Petugas Login — Seed 3 Akun)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik petugas |
| `nama_lengkap` | `VARCHAR(100) NOT NULL` | Nama petugas yang tampil di dashboard & riwayat |
| `username` | `VARCHAR(50) NOT NULL UNIQUE` | Username/email login |
| `password` | `VARCHAR(255) NULL` | Hasil `password_hash($pass, PASSWORD_DEFAULT)` (bcrypt) |

### Tabel 2: `layanan` (Master Tiket & Sewa Tambahan — *Single Source of Truth*)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik layanan |
| `nama` | `VARCHAR(100) NOT NULL` | Mis: `Tiket Weekday`, `Ban Pelampung` |
| `kategori` | `ENUM('tiket_weekend','tiket_weekday','tambahan') NOT NULL` | Kunci auto-deteksi tarif harian! |
| `harga` | `INT NOT NULL` | Harga dalam Rupiah (bilangan bulat, mis `15000`) |
| `satuan` | `VARCHAR(30) NOT NULL` | Mis: `tiket`, `buah`, `unit` |
| `is_active` | `TINYINT(1) NOT NULL DEFAULT 1` | `1` = tampil di etalase & kasir, `0` = nonaktif (`D1-A`) |

### Tabel 3: `transaksi` (Header Pesanan Online & Walk-in)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik transaksi |
| `kode_tiket` | `VARCHAR(50) NULL UNIQUE` | Format: `TS-YYYYMMDD-XXXX` (terisi saat lunas/walk-in) |
| `sumber` | `ENUM('online','walkin') NOT NULL` | Asal pesanan |
| `nama_pengunjung` | `VARCHAR(100) NULL` | Wajib di online; opsional (`NULL`) di walk-in agar antrean kasir cepat |
| `no_hp` | `VARCHAR(20) NULL` | No. WhatsApp/HP pengunjung (opsional di walk-in) |
| `tanggal_kunjungan` | `DATE NOT NULL` | Tanggal berlaku tiket (hanya berlaku 1 hari ini!) |
| `total_harga` | `INT NOT NULL` | Total akhir hasil penjumlahan seluruh `subtotal` |
| `status` | `ENUM('menunggu','lunas','terpakai') NOT NULL DEFAULT 'menunggu'` | Siklus hidup tiket |
| `midtrans_order_id` | `VARCHAR(60) NULL UNIQUE` | ID order untuk API Midtrans (khusus `online`, `NULL` jika `walkin`) |
| `id_user` | `INT NULL` | Merujuk ke `users(id)` (`NULL` saat baru pesan online; terisi saat kasir Redeem atau input Walk-in) |
| `created_at` | `DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP` | Waktu transaksi dibuat |

### Tabel 4: `detail_transaksi` (Rincian Multi-Item)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik detail |
| `id_transaksi` | `INT NOT NULL` | **FK** ➔ `transaksi(id)` (`ON DELETE CASCADE`) |
| `id_layanan` | `INT NOT NULL` | **FK** ➔ `layanan(id)` (`ON DELETE RESTRICT`) |
| `qty` | `INT NOT NULL` | Jumlah item (`>= 1`) |
| `harga_satuan` | `INT NOT NULL` | Salinan harga saat transaksi terjadi (*price snapshot*) |
| `subtotal` | `INT NOT NULL` | `qty * harga_satuan` |

### Tabel 5: `fasilitas` (CMS Katalog Wahana)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik fasilitas |
| `nama` | `VARCHAR(50) NOT NULL` | Judul kartu fasilitas |
| `deskripsi_singkat` | `VARCHAR(150) NOT NULL` | Teks ringkas pada kartu |
| `deskripsi_detail` | `VARCHAR(255) NOT NULL` | Teks untuk tombol `data-info` Detail Fasilitas |
| `gambar` | `VARCHAR(255) NOT NULL` | Path relatif gambar (mis. `assets/images/indoor-pool.jpg` atau `assets/images/fasilitas/xxx.jpg`) |

### Tabel 6: `pengaturan` (CMS Informasi Operasional — 1 Baris Tetap `id = 1`)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT PRIMARY KEY` | Selalu bernilai `1` |
| `jadwal_operasional` | `VARCHAR(150) NOT NULL` | Mis: `Setiap Hari, 07.00 – 17.00 WIB` |
| `alamat` | `VARCHAR(255) NOT NULL` | Alamat lengkap Tirta Sentul Cilacap |
| `no_wa` | `VARCHAR(30) NOT NULL` | Format `628xxxxxxxxxx` agar mudah dibuat link `https://wa.me/...` |
| `link_maps` | `VARCHAR(255) NOT NULL` | URL Google Maps rute lokasi |

---

## 5. Kontrak Variabel, Aturan Bisnis, & Palet Warna

1. **Koneksi Database (`config/koneksi.php`):** Wajib menyediakan variabel global `$conn`. Atur zona waktu PHP di awal file koneksi: `date_default_timezone_set('Asia/Jakarta');`.
2. **Variabel Session Admin (`$_SESSION`):**
   - `$_SESSION['id_user']` (integer)
   - `$_SESSION['nama_lengkap']` (string)
   - `$_SESSION['username']` (string)
3. **Aturan Deteksi Weekday vs Weekend:**
   - Di PHP: `$hari = (int) date('N', strtotime($tanggal));` ➔ angka `1`–`5` (Senin–Jumat) adalah **`tiket_weekday`**, angka `6`–`7` (Sabtu–Minggu) adalah **`tiket_weekend`**.
   - Di JavaScript: `new Date(tanggal + 'T00:00:00').getDay()` ➔ angka `0` (Minggu) dan `6` (Sabtu) adalah **`tiket_weekend`**, angka `1`–`5` adalah **`tiket_weekday`**.
4. **Aturan Deteksi Status "Kadaluarsa" (Tanpa Cron Job):**
   - Di database, status tetap `'lunas'`. Saat ditampilkan di `tiket.php`, `admin/verifikasi.php`, dan `admin/transaksi/index.php`:
   - Jika `$row['status'] === 'lunas' && $row['tanggal_kunjungan'] < date('Y-m-d')` ➔ tampilkan label **"Kadaluarsa"** dan tolak Redeem.
   - Jika `$row['status'] === 'lunas' && $row['tanggal_kunjungan'] > date('Y-m-d')` ➔ di loket verifikasi tampilkan **"Belum Tanggal Kunjungan"** dan tolak Redeem.
   - Redeem **hanya diizinkan** jika `$row['status'] === 'lunas' && $row['tanggal_kunjungan'] === date('Y-m-d')`.
5. **Palet Warna Resmi Tirta Sentul (Wajib Dipakai di `assets/css/style.css` & `admin/assets/admin.css`):**
   - `--primary-color: #0284c7;` (Biru Air)
   - `--primary-hover: #0369a1;` (Biru Gelap Hover)
   - `--navy-color: #0a192f;` (Navy Sidebar / Header)
   - `--bg-light: #f8fafc;` (Latar Halaman)
   - `--text-color: #334155;` • `--text-muted: #64748b;` • `--border-color: #e2e8f0;` • `--white: #ffffff;`

---

## 6. Aturan Git & Pull Request Kelompok

- **Dilarang `git push` langsung ke `main`** setelah repositori dibuat (selalu bekerja di branch sendiri, lalu buka **Pull Request** ke `main`).
- **Format Pesan Commit Konvensional:**
  - `feat(modul): deskripsi singkat perubahan` (fitur baru)
  - `fix(modul): deskripsi perbaikan bug` (perbaikan)
  - `style(modul): rapikan tampilan css` (tampilan)
  - `docs(readme): tambah dokumentasi` (dokumentasi)
- **Disiplin Commit:** Commit setiap selesai **1 sub-langkah kecil yang sudah dites jalan** di browser (target 11–16 commit bermakna per anggota, jauh di atas syarat minimal 10 commit).
- **Sebelum Buka PR:** Selalu tarik pembaruan terbaru dulu (`git pull origin main`) untuk memastikan tidak ada konflik sebelum mengajukan Pull Request.

---

## 7. Kamus Pola Praktikum Generik (Level `L2`)

> **Cara Pakai Kamus Ini:** Contoh di bawah menggunakan nama tabel/variabel **generik** (`contoh_tabel`, `nama_item`) hanya sebagai pengingat sintaks PHP/MySQLi/JS. Kamu tetap harus menuliskan sendiri logika dan nama kolom milik Tirta Sentul sesuai kontrak di atas!

### Pola A — Koneksi MySQLi Prosedural
```php
<?php
date_default_timezone_set('Asia/Jakarta');
$conn = mysqli_connect("localhost", "root", "", "nama_database");
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
```

### Pola B — Prepared Statement (`SELECT`, `INSERT`, `UPDATE`, `DELETE`)
```php
<?php
// 1. SELECT dengan 1 parameter integer ("i")
$stmt = mysqli_prepare($conn, "SELECT * FROM contoh_tabel WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 2. INSERT dengan string & integer ("si")
$stmt = mysqli_prepare($conn, "INSERT INTO contoh_tabel (nama, harga) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "si", $nama, $harga);
mysqli_stmt_execute($stmt);
$id_baru = mysqli_insert_id($conn); // berguna untuk menyimpan detail_transaksi!
mysqli_stmt_close($stmt);
```
*(Huruf tipe bind: `"s"` = string/date, `"i"` = integer, `"d"` = desimal).*

### Pola C — Keamanan Output HTML (Anti XSS)
Selalu bungkus data teks dari database saat dicetak ke HTML:
```php
<?= htmlspecialchars($row['nama_kolom'], ENT_QUOTES, 'UTF-8'); ?>
```

### Pola D — Cek Session & Verifikasi Password
```php
<?php
// Verifikasi saat login:
if ($user && password_verify($password_input, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['id_user'] = $user['id'];
    // redirect ke dashboard
}

// Proteksi halaman admin (cek_session.php):
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['id_user'])) {
    header("Location: /admin/login.php"); // sesuaikan jika memakai subfolder, mis: /sentul-uas/admin/login.php
    exit;
}
```

### Pola E — Upload File Gambar Dasar (`$_FILES`)
```php
<?php
$allowed = ['jpg', 'jpeg', 'png', 'webp'];
$ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
$ukuran_maks = 2 * 1024 * 1024; // 2 MB

if (in_array($ext, $allowed) && $_FILES['foto']['size'] <= $ukuran_maks) {
    $nama_file_baru = time() . "_" . rand(100, 999) . "." . $ext;
    $tujuan = "../../assets/images/fasilitas/" . $nama_file_baru;
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
        $path_db = "assets/images/fasilitas/" . $nama_file_baru;
    }
}
```

### Pola F — Deteksi Hari (Weekday vs Weekend)
```php
<?php
$nomor_hari = (int) date('N', strtotime($tanggal_kunjungan)); // 1=Senin ... 7=Minggu
$jenis_tiket = ($nomor_hari >= 6) ? 'tiket_weekend' : 'tiket_weekday';
```

### Pola G — Konfirmasi Hapus & Cetak Struk (`window.print()`)
```html
<!-- Konfirmasi hapus di tombol/link -->
<a href="hapus.php?id=<?= $row['id']; ?>"
   onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>

<!-- Tombol cetak + CSS sembunyikan elemen non-struk -->
<button type="button" class="no-print" onclick="window.print()">Cetak</button>
<style>
  @media print {
    .no-print, .admin-sidebar { display: none !important; }
  }
</style>
```

### Pola H — Konsep Dasar Request API via `cURL` (Khusus Job 1 — Midtrans Sandbox)
```php
<?php
$ch = curl_init("https://contoh-api.sandbox.midtrans.com/endpoint");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($server_key . ":")
]);
// Jika POST: tambahkan CURLOPT_POST => true dan CURLOPT_POSTFIELDS => json_encode($payload)
$response = curl_exec($ch);
curl_close($ch);
$hasil = json_decode($response, true);
```
