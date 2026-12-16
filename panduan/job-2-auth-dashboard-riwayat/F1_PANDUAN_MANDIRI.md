# F1 — PANDUAN LANGKAH MANDIRI: JOB 2 (MODEL R1)
## Keamanan Login/Session, Dashboard Harian, Riwayat `LEFT JOIN` + Filter, Detail `JOIN`, & Cetak Struk

- **PIC (Nama Anggota):** `[Isi Nama Anggota Job 2]`
- **Rujukan Wajib:** Baca [BLUEPRINT_BERSAMA.md](../BLUEPRINT_BERSAMA.md) terlebih dahulu (kontrak 6 tabel SQL, zonasi CSS anti-konflik, aturan Git, & Kamus Pola Praktikum `L2`).
- **Area File Eksklusifmu:** `admin/assets/job2.css`, `admin/login.php`, `admin/logout.php`, `admin/cek_session.php`, `admin/dashboard.php`, `admin/transaksi/index.php`, `admin/transaksi/detail.php`.
- **Target Commit Terencana:** **11 commit bermakna** (melebihi syarat minimal 10 commit).
- **Syarat Mulai:** Tunggu **PR #1 Epik 0 dari Job 1** masuk ke branch `main` (setelah itu kamu & Job 3 langsung bisa jalan paralel!).

> **Tip Baca:** Klik judul tiap langkah **Commit** di bawah untuk membuka/melipat (*collapse*) instruksi detailnya!  
> **Aturan CSS Anti-Konflik & Alur HTML ➔ CSS:** Jangan mengedit `admin/assets/admin.css` (yang hanya berisi layout shell sidebar/topbar). Tulis HTML halaman terlebih dahulu, lalu tambahkan CSS komponen yang langsung dipakai halamanmu (card login, input form, tombol, alert, kartu dashboard, tabel riwayat, badge status, & `@media print` struk) di **`admin/assets/job2.css`**!

---

## TAHAP 0: Persiapan Lokal & Clone Repositori

1. **Nyalakan Web Server Lokal (Laragon / XAMPP):** Jalankan modul **Apache** dan **MySQL**.
2. **Clone Repositori GitHub** ke folder root web server lokal (mis. folder `www` Laragon atau `htdocs`):
   ```bash
   git clone https://github.com/nkeman200-netizen/tirta-sentul-uas.git sentul-uas
   cd sentul-uas
   ```
   *(Jika sebelumnya sudah pernah `git clone` untuk membaca folder `panduan/`, cukup masuk ke folder proyek lalu jalankan `git checkout main` dan `git pull origin main`!)*
3. **Import Database Awal:**
   - Buka phpMyAdmin / Navicat / HeidiSQL, klik **Import**, pilih `database/db_tirta_sentul.sql` ➔ jalankan.
   - Pastikan 6 tabel terisi lengkap dengan data awal (*seed*).
4. **Buat Branch Pertama (Autentikasi & Session):**
   ```bash
   git checkout -b feat/job2-auth
   ```

---

## TAHAP 1: Gerbang Keamanan Login & Session (Commit #1 – #3)
*(Selesaikan Commit #1 s.d. #3 lalu segera **Merge PR #1 Auth ke `main`** agar Job 1 dan Job 3 langsung bisa menguji proteksi `cek_session.php` sungguhan!)*

<details>
<summary><strong>Commit #1 — Tampilan Halaman Login & Validasi Form JS (admin/login.php & job2.css)</strong></summary>

- **Target File:** `admin/login.php`, `admin/assets/job2.css`
- **Kontrak Wajib:**
  - Panggil `admin/assets/admin.css` dan `admin/assets/job2.css` di `<head>`.
  - Gunakan palet warna `:root` UTS (Biru Air `#0284c7`, Navy `#0a192f`, latar `#f8fafc`).
- **Alur Logika (HTML + CSS + JS):**
  1. Di `admin/login.php`, buat struktur HTML `<form method="POST" id="form-login">` di dalam `.login-page` & `.login-card` dengan input `username`, `password`, tombol **Masuk**, dan area pesan error/logout.
  2. Setelah HTML-nya siap, buka `admin/assets/job2.css` lalu tulis style yang dipakai: `.login-page`, `.login-card`, styling input form, tombol **Masuk**, dan kotak pesan error/alert.
  3. Tambahkan validasi JavaScript sederhana pada event `submit` agar menolak kirim form bila `username` atau `password` masih kosong.
- **Checklist Uji Coba:**
  - [ ] Buka `admin/login.php` di browser lokal (mis. `http://uas.test/admin/login.php` atau `http://localhost/sentul-uas/admin/login.php`) ➔ kotak login tampil rapi di tengah layar.
  - [ ] Klik **Masuk** saat kosong ➔ muncul peringatan JS dan form tidak reload.
- **Perintah Git:**
  ```bash
  git add admin/login.php admin/assets/job2.css
  git commit -m "feat(auth): buat tampilan halaman login admin dan validasi form js"
  ```
- **Cek Pemahaman:** *Mengapa kita menulis gaya `.login-page` di `admin/assets/job2.css` dan bukan di `admin/assets/admin.css`?*

</details>

<details>
<summary><strong>Commit #2 — Proses Autentikasi Login Petugas (admin/login.php)</strong></summary>

- **Target File:** `admin/login.php`
- **Kontrak Wajib:**
  - Gunakan `mysqli_prepare()` (**Pola B**) dan `password_verify()` (**Pola D**).
  - Setelah berhasil, wajib set 3 variabel session sesuai Blueprint: `$_SESSION['id_user']`, `$_SESSION['nama_lengkap']`, dan `$_SESSION['username']`.
- **Alur Logika (Pseudocode PHP):**
  1. Jalankan `session_start();`. Jika `$_SESSION['id_user']` sudah ada, langsung redirect ke `dashboard.php`.
  2. Saat `POST`: ambil `username` (`trim`) dan `password`, lalu `SELECT id, nama_lengkap, username, password FROM users WHERE username = ?`.
  3. Jika baris ketemu **DAN** `password_verify($password, $user['password'])`:
     - Jalankan `session_regenerate_id(true);`, simpan 3 variabel `$_SESSION` (`$_SESSION['id_user'] = $user['id']`, `nama_lengkap`, `username`), lalu `header("Location: dashboard.php"); exit;`.
  4. Jika gagal: tampilkan pesan generik *"Username atau password salah!"*.
- **Checklist Uji Coba:**
  - [ ] Password salah ➔ muncul pesan error, tidak bisa masuk.
  - [ ] Akun petugas dari seed `.sql` ➔ berhasil login!
- **Perintah Git:**
  ```bash
  git add admin/login.php
  git commit -m "feat(auth): tambah proses autentikasi login dengan prepared statement dan password_verify"
  ```
- **Cek Pemahaman:** *Mengapa pesan error login sebaiknya berbunyi "Username atau password salah" daripada menyebut spesifik apakah username-nya yang tidak ada?*

</details>

<details>
<summary><strong>Commit #3 — Proteksi Session (admin/cek_session.php) & Logout (admin/logout.php) (+ PR #1 ke main!)</strong></summary>

- **Target File:** `admin/cek_session.php`, `admin/logout.php`
- **Kontrak Wajib:**
  - Ganti placeholder `admin/cek_session.php` dengan kode pelindung sungguhan (**Pola D**).
  - Wajib menghentikan eksekusi dengan `exit;` setelah `header("Location: ...")`!
- **Alur Logika (Pseudocode PHP):**
  1. Di `cek_session.php`: cek `session_status() === PHP_SESSION_NONE` ➔ `session_start()`. Jika `empty($_SESSION['id_user'])`, redirect ke `/admin/login.php` (atau `/sentul-uas/admin/login.php` jika memakai subfolder) lalu `exit;`.
  2. Di `logout.php`: `session_start(); $_SESSION = []; session_destroy();`, lalu redirect ke `login.php?pesan=logout` dan `exit;`.
- **Checklist Uji Coba:**
  - [ ] Buka jendela *Incognito* (belum login), akses langsung `admin/cek_session.php` di browser ➔ otomatis terpental ke `admin/login.php`!
  - [ ] Login lalu klik Logout ➔ session bersih, tekan Back & refresh ➔ tetap terpental ke `login.php`.
- **Perintah Git & PR #1 (Aktifkan Proteksi Session untuk Semua Anggota!):**
  ```bash
  git add admin/cek_session.php admin/logout.php
  git commit -m "feat(auth): implementasi proteksi cek_session dan fitur logout"
  git push -u origin feat/job2-auth
  ```
  *Buka GitHub ➔ buat Pull Request dari `feat/job2-auth` ke `main` ➔ minta Ketua review & Merge!*
- **Cek Pemahaman:** *Kenapa perintah `exit;` wajib ditulis tepat setelah `header("Location: ...")` di `cek_session.php`?*

</details>

---

## TAHAP 2: Dashboard Harian, Riwayat `LEFT JOIN`, Detail `JOIN`, & Struk (Commit #4 – #11)

Pindah ke `main`, tarik pembaruan terbaru, lalu buat branch fitur kedua:
```bash
git checkout main
git pull origin main
git checkout -b feat/job2-dashboard-riwayat
```

<details>
<summary><strong>Commit #4 — Dashboard Statistik Harian (admin/dashboard.php & job2.css)</strong></summary>

- **Target File:** `admin/dashboard.php`, `admin/assets/job2.css`
- **Kontrak Wajib:** Baris pertama wajib `require_once 'cek_session.php';` & `require_once '../config/koneksi.php';`, bungkus dengan `header_admin.php` & `footer_admin.php`.
- **Alur Logika (Pseudocode PHP + CSS):**
  1. Ambil `$hari_ini = date('Y-m-d');`.
  2. Jalankan 4 query statistik hari ini:
     - Total transaksi valid hari ini (`COUNT(*)` di mana `tanggal_kunjungan = ?` & `status IN ('lunas','terpakai')`).
     - Tiket online belum diredeem hari ini (`status = 'lunas' AND tanggal_kunjungan = ?`).
     - Tiket sudah dipakai/masuk hari ini (`status = 'terpakai' AND tanggal_kunjungan = ?`).
     - Total pendapatan hari ini (`COALESCE(SUM(total_harga), 0)` di mana `status IN ('lunas','terpakai') AND DATE(created_at) = ?`).
  3. Tambahkan layout `.stat-grid` (CSS Grid 4 kolom responsif) di `admin/assets/job2.css` dan cetak keempat kartu statistik.
- **Checklist Uji Coba:**
  - [ ] Akses `admin/dashboard.php` tanpa login ➔ terpental ke `login.php`.
  - [ ] Setelah login ➔ 4 kartu angka tampil rapi (bila kosong tampil `0` / `Rp 0`, bukan error).
- **Perintah Git:**
  ```bash
  git add admin/dashboard.php admin/assets/job2.css
  git commit -m "feat(dashboard): buat halaman dashboard dengan 4 kartu statistik harian"
  ```
- **Cek Pemahaman:** *Apa fungsi `COALESCE(SUM(total_harga), 0)` di SQL ketika hari ini belum ada satu pun transaksi?*

</details>

<details>
<summary><strong>Commit #5 — Tabel 5 Transaksi Terbaru & Pintasan Operasional (admin/dashboard.php & job2.css)</strong></summary>

- **Target File:** `admin/dashboard.php`, `admin/assets/job2.css`
- **Alur Logika (Pseudocode PHP + CSS):**
  1. Tambahkan 2 tombol pintas cepat di bawah kartu statistik: **Verifikasi Kode Tiket** (`verifikasi.php`) dan **+ Transaksi Walk-in Baru** (`transaksi/tambah.php`).
  2. Query 5 transaksi terbaru: `SELECT t.*, u.nama_lengkap AS nama_petugas FROM transaksi t LEFT JOIN users u ON t.id_user = u.id ORDER BY t.created_at DESC LIMIT 5`.
  3. Tampilkan dalam tabel `.table-admin` lengkap dengan badge status dan link **Detail** ke `transaksi/detail.php?id=...`, lalu lengkapi style tabel, badge, dan tombol di `admin/assets/job2.css` jika belum ada.
- **Checklist Uji Coba:**
  - [ ] Tabel 5 transaksi terbaru tampil rapi (atau tampil teks *"Belum ada transaksi"* bila tabel masih kosong).
- **Perintah Git:**
  ```bash
  git add admin/dashboard.php admin/assets/job2.css
  git commit -m "feat(dashboard): tambah tombol pintas operasional dan tabel 5 transaksi terbaru"
  ```
- **Cek Pemahaman:** *Apa fungsi klausa `ORDER BY t.created_at DESC LIMIT 5` pada query dashboard ini?*

</details>

<details>
<summary><strong>Commit #6 — Halaman Riwayat Transaksi dengan LEFT JOIN (admin/transaksi/index.php)</strong></summary>

- **Target File:** `admin/transaksi/index.php`
- **Kontrak Wajib:**
  - Baris pertama `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`.
  - Wajib pakai **`LEFT JOIN users`** (bukan `INNER JOIN`!) agar transaksi online yang `id_user`-nya masih `NULL` tetap tampil!
- **Alur Logika (Pseudocode SQL & PHP):**
  1. Query: `SELECT t.*, u.nama_lengkap AS nama_petugas FROM transaksi t LEFT JOIN users u ON t.id_user = u.id ORDER BY t.created_at DESC`.
  2. Tampilkan kolom: No, Kode Tiket, Sumber (`Online`/`Walk-in`), Nama Pengunjung (`htmlspecialchars($row['nama_pengunjung'] ?? 'Pengunjung Walk-in')`), Tgl Kunjungan, Total Harga, Status (terapkan deteksi **Kadaluarsa** bila `status === 'lunas' && tanggal_kunjungan < date('Y-m-d')`), Petugas (`htmlspecialchars($row['nama_petugas'] ?? 'Online / Belum Redeem')`), dan tombol **Detail & Struk** (`detail.php?id=...`).
- **Checklist Uji Coba:**
  - [ ] Masukkan 1 contoh baris transaksi online (`id_user = NULL`) & 1 walk-in di phpMyAdmin (atau dari modul Job 1) ➔ keduanya tampil lengkap tanpa ada yang hilang!
- **Perintah Git:**
  ```bash
  git add admin/transaksi/index.php
  git commit -m "feat(riwayat): buat halaman riwayat transaksi menggunakan left join users"
  ```
- **Cek Pemahaman:** *Apa yang terjadi pada transaksi online yang belum diredeem jika query ini memakai `INNER JOIN users`?*

</details>

<details>
<summary><strong>Commit #7 — Pencarian Nama Pengunjung & Kode Tiket via Prepared Statement (admin/transaksi/index.php)</strong></summary>

- **Target File:** `admin/transaksi/index.php`
- **Kontrak Wajib:** Semua parameter pencarian WAJIB memakai **`mysqli_prepare()`** (dilarang menempel `$_GET['cari']` langsung ke string SQL!).
- **Alur Logika (Pseudocode PHP):**
  1. Tambah form pencarian `method="GET"` di atas tabel: input `name="cari"` (placeholder *"Cari nama pengunjung atau kode tiket..."*) + tombol **Cari** + tombol **Reset**.
  2. Jika `$cari = trim($_GET['cari'] ?? '')` tidak kosong, tambahkan `WHERE (t.nama_pengunjung LIKE ? OR t.kode_tiket LIKE ?)` dengan binding `"%" . $cari . "%"`.
  3. Pertahankan nilai input pencarian memakai `value="<?= htmlspecialchars($cari) ?>"`.
- **Checklist Uji Coba:**
  - [ ] Cari sebagian nama pengunjung atau kode `TS-...` ➔ baris tersaring akurat; klik Reset ➔ semua data kembali tampil.
- **Perintah Git:**
  ```bash
  git add admin/transaksi/index.php
  git commit -m "feat(riwayat): tambah fitur pencarian nama pengunjung dan kode tiket"
  ```
- **Cek Pemahaman:** *Apa arti tanda `%` di depan dan belakang kata kunci pada pola `LIKE '%kata%'` di SQL?*

</details>

<details>
<summary><strong>Commit #8 — Filter Rentang Tanggal & Total Pemasukan Terfilter (admin/transaksi/index.php — M6)</strong></summary>

- **Target File:** `admin/transaksi/index.php`, `admin/assets/job2.css`
- **Alur Logika (Pseudocode PHP):**
  1. Tambahkan input `tgl_awal` (`type="date"`) dan `tgl_akhir` (`type="date"`) pada form filter `GET` yang sama.
  2. Gabungkan filter secara dinamis memakai `WHERE 1=1`:
     - Jika `cari` diisi ➔ tambah `AND (t.nama_pengunjung LIKE ? OR t.kode_tiket LIKE ?)`.
     - Jika `tgl_awal` & `tgl_akhir` diisi ➔ tambah `AND t.tanggal_kunjungan BETWEEN ? AND ?`.
  3. Saat meloop baris hasil query, jumlahkan `total_harga` khusus untuk baris yang statusnya `'lunas'` atau `'terpakai'` menjadi `$total_pemasukan`, lalu tampilkan dalam kotak ringkasan rapi (tambahkan style ringkasan di `job2.css`).
- **Checklist Uji Coba:**
  - [ ] Pilih rentang tanggal tertentu ➔ tabel & kotak **Total Pemasukan Terfilter** langsung menyesuaikan secara akurat!
- **Perintah Git:**
  ```bash
  git add admin/transaksi/index.php admin/assets/job2.css
  git commit -m "feat(riwayat): tambah filter rentang tanggal between dan total pemasukan terfilter"
  ```
- **Cek Pemahaman:** *Mengapa baris berstatus `'menunggu'` tidak ikut dijumlahkan ke dalam Total Pemasukan?*

</details>

<details>
<summary><strong>Commit #9 — Halaman Detail Transaksi dengan JOIN 4 Tabel (admin/transaksi/detail.php)</strong></summary>

- **Target File:** `admin/transaksi/detail.php`
- **Kontrak Wajib:**
  - Baris pertama `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`.
  - Menampilkan detail lengkap memakai **`JOIN`** (`transaksi`, `detail_transaksi`, `layanan`, & `LEFT JOIN users`).
- **Alur Logika (Pseudocode PHP):**
  1. Ambil `$id = (int) ($_GET['id'] ?? 0);`.
  2. Query 1 (Header): `SELECT t.*, u.nama_lengkap AS nama_petugas FROM transaksi t LEFT JOIN users u ON t.id_user = u.id WHERE t.id = ?`. Jika tidak ada, tampilkan pesan *"Transaksi tidak ditemukan"*.
  3. Query 2 (Rincian Item): `SELECT d.*, l.nama, l.satuan FROM detail_transaksi d INNER JOIN layanan l ON d.id_layanan = l.id WHERE d.id_transaksi = ?`.
  4. Tampilkan kartu detail lengkap: Kode Tiket, Sumber, Nama Pengunjung (`?? 'Pengunjung Walk-in'`), No. HP (`?? '-'`), Tanggal Kunjungan, Status, Petugas, tabel rincian (`Nama Layanan`, `Harga Satuan` dari `d.harga_satuan`, `Qty`, `Subtotal`), serta **Grand Total**.
- **Checklist Uji Coba:**
  - [ ] Klik tombol **Detail & Struk** dari Riwayat ➔ seluruh item tampil akurat sesuai isi `detail_transaksi`!
- **Perintah Git:**
  ```bash
  git add admin/transaksi/detail.php
  git commit -m "feat(riwayat): buat halaman detail transaksi menggunakan join 4 tabel"
  ```
- **Cek Pemahaman:** *Kenapa di tabel rincian kita mencetak `d.harga_satuan` (dari `detail_transaksi`), bukan `l.harga` (dari tabel `layanan`)?*

</details>

<details>
<summary><strong>Commit #10 — Fitur Cetak Struk Kasir dengan @media print (admin/transaksi/detail.php & job2.css — M7)</strong></summary>

- **Target File:** `admin/transaksi/detail.php`, `admin/assets/job2.css`
- **Alur Logika (HTML + CSS — Pola G):**
  1. Di `detail.php`, bungkus area struk dengan `.struk-area` (tambahkan kop *"TIRTA SENTUL WATERPARK & HALL CILACAP"*), lalu pasang tombol **"Cetak Struk"** (`onclick="window.print()"`) dan **"Kembali"** dengan class `.no-print`.
  2. Di `admin/assets/job2.css`, tulis blok `@media print` yang menyembunyikan `.admin-sidebar`, `.admin-topbar`, dan `.no-print`, serta membuat `.struk-area` tampil bersih penuh di kertas cetak.
- **Checklist Uji Coba:**
  - [ ] Klik **Cetak Struk** ➔ preview print Chrome/Edge rapi tanpa sidebar dan tanpa tombol cetak!
- **Perintah Git:**
  ```bash
  git add admin/transaksi/detail.php admin/assets/job2.css
  git commit -m "feat(struk): tambah fitur cetak struk kasir dengan aturan css media print"
  ```
- **Cek Pemahaman:** *Bagaimana `@media print` menyembunyikan sidebar saat dicetak tanpa menghapus sidebar dari tampilan layar monitor?*

</details>

<details>
<summary><strong>Commit #11 — Kontribusi README.md & Bukti Screenshot Laporan PDF (+ PR Final!)</strong></summary>

- **Target File:** `README.md`
- **Alur Kerja:**
  1. Jalankan `git pull origin main` untuk sinkronisasi dengan Job 1 & Job 3.
  2. Tambahkan dokumentasi modulmu di `README.md` (Login/Session, Dashboard Harian, Riwayat `LEFT JOIN` + Filter, Detail `JOIN`, & Cetak Struk).
  3. Ambil screenshot untuk Laporan PDF: Halaman Login, Dashboard Harian, Halaman Riwayat + Filter Tanggal, Halaman Detail Transaksi, dan Preview Cetak Struk.
- **Perintah Git & PR Final:**
  ```bash
  git pull origin main
  git add README.md
  git commit -m "docs(job2): lengkapi dokumentasi modul auth, dashboard, riwayat, dan struk di readme"
  git push -u origin feat/job2-dashboard-riwayat
  ```
  *Buka GitHub ➔ buat Pull Request ke `main` ➔ minta Ketua review & Merge!*

</details>

---

## TAHAP 3: Persiapan Presentasi & Latihan *Live Coding* (Bobot 20% Individu)

### A. 6 Pertanyaan Kritis yang Paling Mungkin Ditanyakan Dosen kepadamu
1. Bagaimana `cek_session.php` mencegah pengguna yang belum login mengakses halaman di dalam folder `/admin/` secara langsung?
2. Jelaskan cara kerja `password_verify()` dan `session_regenerate_id(true)` pada proses login!
3. Mengapa query Riwayat Transaksi memakai `LEFT JOIN users`, sedangkan query Rincian Item di Detail memakai `INNER JOIN layanan`?
4. Bagaimana cara kerja filter pencarian `LIKE` dan rentang tanggal `BETWEEN` secara aman dengan `mysqli_prepare()`?
5. Mengapa rincian item di struk mengambil `harga_satuan` dari `detail_transaksi`, bukan dari tabel `layanan`?
6. Bagaimana aturan `@media print` di `job2.css` bekerja saat kasir menekan tombol **Cetak Struk**?

### B. 3 Latihan Modifikasi Langsung (*Live Coding* — Target 3 Menit per Soal)
1. **Latihan 1:** *"Di `admin/transaksi/index.php`, tambahkan 1 filter dropdown baru untuk menyaring sumber transaksi (`Semua`, `Online`, atau `Walk-in`)!"*
2. **Latihan 2:** *"Di `admin/dashboard.php`, tampilkan sapaan `Halo, [Nama Petugas]` beserta tanggal hari ini dalam format `10 Januari 2026`!"*
3. **Latihan 3:** *"Di `admin/transaksi/detail.php`, tambahkan 1 baris `Total Jumlah Item` (penjumlahan seluruh `qty`) di bagian bawah rincian struk!"*
