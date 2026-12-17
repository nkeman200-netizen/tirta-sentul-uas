# F1 — PANDUAN LANGKAH MANDIRI: JOB 1 (MODEL R1)
## Fondasi DB, Layout Global Admin, Guest Checkout Midtrans, E-Ticket, Verifikasi Kode, & Walk-in Multi-Item

- **PIC (Nama Anggota):** `[Isi Nama Anggota Job 1]`
- **Rujukan Wajib:** Baca [BLUEPRINT_BERSAMA.md](../BLUEPRINT_BERSAMA.md) terlebih dahulu (kontrak 6 tabel SQL, zonasi CSS anti-konflik, aturan Git, & Kamus Pola Praktikum `L2`).
- **Area File Eksklusifmu:** `.gitignore`, `database/db_tirta_sentul.sql`, `config/koneksi.php`, `config/midtrans.example.php`, `config/midtrans_helper.php`, `assets/css/transaksi.css`, `admin/assets/admin.css` (global), `admin/assets/job1.css`, `admin/layout/header_admin.php`, `admin/layout/footer_admin.php`, `pesan_tiket.php`, `proses_pesan.php`, `bayar.php`, `proses_verifikasi_bayar.php`, `tiket.php`, `admin/verifikasi.php`, `admin/transaksi/tambah.php`, `admin/transaksi/proses_tambah.php`.
- **Target Commit Terencana:** **16 commit bermakna** (melebihi syarat minimal 10 commit).

> **Tip Baca:** Klik judul tiap langkah **Commit** di bawah untuk membuka/melipat (*collapse*) instruksi detailnya!

---

## TAHAP 0: Persiapan Lokal & Repositori GitHub

1. **Nyalakan Web Server Lokal (Laragon / XAMPP):** Jalankan modul **Apache** dan **MySQL**.
2. **Clone Repositori GitHub:**
   - Pastikan 2 anggota tim lain sudah diundang sebagai *Collaborator* di repo `nkeman200-netizen/tirta-sentul-uas`.
   - Buka terminal di folder root web server lokal (mis. folder `www` Laragon atau `htdocs`), lalu jalankan:
     ```bash
     git clone https://github.com/nkeman200-netizen/tirta-sentul-uas.git sentul-uas
     cd sentul-uas
     ```
   *(Catatan: jika folder lokalmu sudah terhubung ke repo bersama, cukup pastikan berada di branch `main` terbaru. Folder `panduan/` sudah tersedia di `main` di luar Epik 0 agar tetap bisa dibaca tim).*
3. **Siapkan Akun Midtrans Sandbox (Gratis):**
   - Daftar di `dashboard.sandbox.midtrans.com` (mode **Sandbox**), lalu catat **Client Key** (`SB-Mid-client-...`) dan **Server Key** (`SB-Mid-server-...`) di *Settings ➔ Access Keys*.
   - **JANGAN PERNAH** meng-commit kunci asli ke GitHub!
4. **Buat Branch Pertama (Epik 0 Tunggal):**
   ```bash
   git checkout -b feat/job1-fondasi
   ```

---

## TAHAP 1: Epik 0 Tunggal — Fondasi DB & Layout Admin (Commit #1 – #5)
*(Selesaikan Commit #1 s.d. #5 lalu segera **Merge PR #1 ke `main`** supaya Job 2 & Job 3 langsung bisa jalan paralel di hari yang sama!)*

<details>
<summary><strong>Commit #1 — Struktur Folder, Migrasi Aset UTS, & .gitignore</strong></summary>

- **Target File:** `.gitignore`, `assets/css/style.css`, `assets/js/script.js`, `index.php`, `tentang.php`, `fasilitas.php`, folder `assets/images/` (salin dari proyek UTS), `assets/images/fasilitas/.gitkeep`.
- **Kontrak Wajib:**
  - Di dalam `.gitignore`, tulis minimal: `config/midtrans.php`.
  - Salin utuh `style.css` (ke `assets/css/style.css`), `script.js` (ke `assets/js/script.js`), semua gambar, serta `index.html`, `tentang.html`, `fasilitas.html` dari proyek UTS `sentul` lalu langsung rename ke `.php` (`index.php`, `tentang.php`, `fasilitas.php`) agar tidak bentrok `index.html` vs `index.php`.
- **Alur Kerja:**
  1. Buat folder `config/`, `database/`, `includes/`, `assets/images/fasilitas/`, `admin/assets/`, `admin/layout/`, `admin/transaksi/`, `admin/layanan/`, `admin/fasilitas/`.
  2. Salin aset UTS dan buat `.gitignore`.
- **Checklist Uji Coba:**
  - [ ] Cek `git status`: aset UTS terdeteksi dan `.gitignore` terbaca.
- **Perintah Git:**
  ```bash
  git add .gitignore assets/ index.php tentang.php fasilitas.php
  git commit -m "chore(init): siapkan struktur folder, aset uts, dan gitignore"
  ```
- **Cek Pemahaman:** *Mengapa `config/midtrans.php` wajib masuk `.gitignore`, padahal `config/midtrans.example.php` boleh di-commit?*

</details>

<details>
<summary><strong>Commit #2 — Skema 6 Tabel Database & Relasi Foreign Key (database/db_tirta_sentul.sql)</strong></summary>

- **Target File:** `database/db_tirta_sentul.sql`
- **Kontrak Wajib:** Buat 6 tabel persis sesuai Bagian 4 [BLUEPRINT_BERSAMA.md](../BLUEPRINT_BERSAMA.md): `users`, `layanan`, `transaksi`, `detail_transaksi`, `fasilitas`, `pengaturan`.
- **Alur Logika (Pseudocode SQL):**
  1. `CREATE DATABASE IF NOT EXISTS db_tirta_sentul; USE db_tirta_sentul;`.
  2. Buat tabel induk: `users`, `layanan`, `fasilitas`, `pengaturan`.
  3. Buat `transaksi` dengan kolom `id_user INT NULL` (merujuk ke `users(id)`, bisa ditambahkan `FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE SET NULL`).
  4. Buat `detail_transaksi` dengan `FOREIGN KEY (id_transaksi) REFERENCES transaksi(id) ON DELETE CASCADE` dan `FOREIGN KEY (id_layanan) REFERENCES layanan(id) ON DELETE RESTRICT`.
- **Checklist Uji Coba:**
  - [ ] Import lewat phpMyAdmin ➔ 0 error, cek menu *Designer* pastikan garis relasi terlihat jelas.
- **Perintah Git:**
  ```bash
  git add database/db_tirta_sentul.sql
  git commit -m "feat(db): buat skema 6 tabel berelasi dan foreign key tirta sentul"
  ```
- **Cek Pemahaman:** *Apa bedanya `ON DELETE CASCADE` pada `id_transaksi` dengan `ON DELETE RESTRICT` pada `id_layanan`?*

</details>

<details>
<summary><strong>Commit #3 — Data Awal (Seed), Koneksi DB, & Template Config Midtrans</strong></summary>

- **Target File:** `database/db_tirta_sentul.sql`, `config/koneksi.php`, `config/midtrans.example.php`.
- **Kontrak Wajib:**
  - `config/koneksi.php` wajib menyetel `date_default_timezone_set('Asia/Jakarta');` dan menyediakan `$conn` (**Pola A**).
  - Seed 3 akun petugas di `users` memakai hasil `password_hash()` (bukan teks polos dan bukan `SHA2`), data awal `layanan` (`tiket_weekday` `15000`, `tiket_weekend` `20000`, & item `tambahan`), 4 `fasilitas` UTS, dan 1 baris `pengaturan` (`id = 1`).
  - `config/midtrans.example.php` berisi placeholder `$midtrans_client_key` & `$midtrans_server_key`.
- **Checklist Uji Coba:**
  - [ ] Import ulang `.sql` ➔ 6 tabel terisi data awal.
  - [ ] Buka `config/koneksi.php` di browser lokal (mis. `http://uas.test/config/koneksi.php` atau `http://localhost/sentul-uas/config/koneksi.php`) ➔ layar putih bersih tanpa error.
- **Perintah Git:**
  ```bash
  git add database/db_tirta_sentul.sql config/koneksi.php config/midtrans.example.php
  git commit -m "feat(config): tambah data seed awal, koneksi mysqli, dan template midtrans"
  ```
- **Cek Pemahaman:** *Mengapa password petugas wajib disimpan memakai `password_hash()` dan bukan teks polos?*

</details>

<details>
<summary><strong>Commit #4 — Template HTML Header/Footer Admin & Placeholder cek_session.php</strong></summary>

- **Target File:** `admin/layout/header_admin.php`, `admin/layout/footer_admin.php`, `admin/cek_session.php` (placeholder sementara).
- **Kontrak Wajib (Alur Natural HTML ➔ CSS):**
  - Buat kerangka HTML panel admin lebih dulu agar CSS di Commit #5 langsung punya struktur HTML yang jelas untuk di-styling.
  - Definisikan `$base_admin` di `header_admin.php` (mis. `"/admin"` untuk virtual host Laragon seperti `.test`, atau `"/sentul-uas/admin"` untuk akses subfolder) agar path CSS dan link menu aman dipanggil dari subfolder (`admin/transaksi/`, `admin/layanan/`, `admin/fasilitas/`).
  - Panggil keempat CSS di `<head>`: `admin.css`, `job1.css`, `job2.css`, dan `job3.css`.
  - Siapkan struktur class layout shell (`.admin-wrapper`, `.admin-sidebar`, `.sidebar-brand`, `.sidebar-menu`, `.admin-main`, `.admin-topbar`, `.admin-user-info`) dan 8 menu sidebar: Dashboard, Verifikasi Kode, Transaksi Walk-in, Riwayat Transaksi, Master Layanan, CMS Fasilitas, Pengaturan Situs, dan Logout.
  - Buat `admin/cek_session.php` placeholder 2 baris (`session_start();`) sementara agar halaman Job 1 & Job 3 tidak fatal error saat di-`require_once` sebelum Job 2 menyelesaikan PR autentikasi sungguhan.
- **Checklist Uji Coba:**
  - [ ] Struktur HTML `header_admin.php` dan `footer_admin.php` bebas error PHP (`include`/`require` aman).
- **Perintah Git:**
  ```bash
  git add admin/layout/ admin/cek_session.php
  git commit -m "feat(admin): buat template html layout admin dan placeholder cek_session"
  ```
- **Cek Pemahaman:** *Mengapa di `header_admin.php` kita menggunakan variabel `$base_admin` daripada menulis link relatif seperti `dashboard.php`?*

</details>

<details>
<summary><strong>Commit #5 — CSS Layout Shell Admin & 3 File Zonasi Kosong (+ PR #1 ke main!)</strong></summary>

- **Target File:** `admin/assets/admin.css`, `admin/assets/job1.css`, `admin/assets/job2.css`, `admin/assets/job3.css`.
- **Kontrak Wajib (Anti Konflik CSS & Tanpa CSS Nganggur):**
  - `admin.css` **hanya** berisi CSS yang langsung dipakai oleh `header_admin.php` & `footer_admin.php`: `*` reset, `:root` (palet warna UTS), `body`, `.admin-wrapper`, `.admin-sidebar`, `.sidebar-*`, `.admin-main`, `.admin-topbar`, `.admin-user-info`, dan `@media (max-width: 768px)` khusus layout shell. **Jangan membuat CSS komponen (card, tabel, form, tombol, badge) sebelum halaman HTML-nya dibuat!**
  - Buat 3 file zonasi kosong siap isi (`job1.css`, `job2.css`, `job3.css`) dengan komentar header zona masing-masing. Setelah Epik 0 merge, setiap anggota baru menulis CSS komponen halaman persis saat HTML-nya dibuat di file `jobX.css` miliknya!
- **Checklist Uji Coba:**
  - [ ] Coba muat sementara `header_admin.php` + `footer_admin.php` di browser ➔ sidebar Navy & topbar tampil rapi dan responsif tanpa CSS yang mubazir.
- **Perintah Git & PR #1 (Buka Gerbang Paralel untuk Job 2 & Job 3!):**
  ```bash
  git add admin/assets/
  git commit -m "style(admin): buat css layout shell admin dan 3 file css zonasi kosong"
  git push -u origin feat/job1-fondasi
  ```
  *Buka GitHub ➔ buat Pull Request dari `feat/job1-fondasi` ke `main` ➔ Merge ➔ kabari Job 2 & Job 3 untuk langsung `git clone` dan mulai paralel!*
- **Cek Pemahaman:** *Bagaimana pemisahan `admin.css` layout shell dan `job1/2/3.css` mencegah terjadinya merge conflict Git sekaligus menjaga CSS tetap dipakai sesuai kebutuhan?*

</details>

---

## TAHAP 2: Guest Checkout, Midtrans Sandbox, & E-Ticket (Commit #6 – #11)

Pindah ke `main`, tarik pembaruan, lalu buat branch fitur utama:
```bash
git checkout main
git pull origin main
git checkout -b feat/job1-transaksi-midtrans
```

<details>
<summary><strong>Commit #6 — Tampilan Form Guest Checkout (pesan_tiket.php)</strong></summary>

- **Target File:** `pesan_tiket.php`, `assets/css/transaksi.css`
- **Kontrak Wajib:**
  - Ambil seluruh layanan aktif (`SELECT * FROM layanan WHERE is_active = 1`).
  - Field `<form action="proses_pesan.php" method="POST" id="form-pesan">`: `nama_pengunjung` (wajib di online), `no_hp` (wajib di online), `tanggal_kunjungan` (`min="<?= date('Y-m-d'); ?>"`), `qty_tiket` (`min="1"`), serta daftar layanan `tambahan` (`qty_tambahan[id]`, `min="0"`).
  - Simpan angka harga Weekday & Weekend pada atribut `data-harga` agar bisa dibaca JavaScript.
- **Checklist Uji Coba:**
  - [ ] Buka `pesan_tiket.php` di browser lokal ➔ layanan tampil dari database dan tanggal kemarin tidak bisa dipilih.
- **Perintah Git:**
  ```bash
  git add pesan_tiket.php assets/css/transaksi.css
  git commit -m "feat(checkout): buat tampilan form pemesanan tiket guest checkout"
  ```
- **Cek Pemahaman:** *Mengapa daftar harga diambil dengan syarat `WHERE is_active = 1`?*

</details>

<details>
<summary><strong>Commit #7 — JS Auto Weekday/Weekend, Hitung Total Real-Time, & Validasi Form</strong></summary>

- **Target File:** `pesan_tiket.php`, `assets/css/transaksi.css`
- **Alur Logika (Pseudocode JS):**
  1. Baca `tanggal_kunjungan` dengan `new Date(tanggal + 'T00:00:00').getDay()`: nilai `0` atau `6` ➔ **Weekend**, `1`–`5` ➔ **Weekday**.
  2. Tampilkan badge jenis tarif otomatis, hitung `qty_tiket * harga_aktif` + seluruh layanan tambahan yang `qty > 0`, lalu cetak Total Bayar format Rupiah.
  3. Validasi event `submit`: tolak bila nama kosong, no. HP < 10 digit, tanggal belum dipilih, atau `qty_tiket < 1`.
- **Checklist Uji Coba:**
  - [ ] Ubah tanggal Rabu ➔ Minggu: tarif tiket otomatis berubah Rp 15.000 ➔ Rp 20.000 & total terhitung ulang seketika.
- **Perintah Git:**
  ```bash
  git add pesan_tiket.php
  git commit -m "feat(checkout): tambah js deteksi weekday weekend, hitung total, dan validasi"
  ```
- **Cek Pemahaman:** *Kenapa di JavaScript kita menambahkan `'T00:00:00'` saat membuat objek `Date` dari input tanggal?*

</details>

<details>
<summary><strong>Commit #8 — Proses Validasi Server & Simpan Pesanan Online (proses_pesan.php)</strong></summary>

- **Target File:** `proses_pesan.php`
- **Kontrak Wajib:**
  - **JANGAN percaya total harga dari browser!** Hitung ulang 100% di server PHP dari tabel `layanan`.
- **Alur Logika (Pseudocode PHP):**
  1. Validasi `POST`, tanggal (`>= date('Y-m-d')`), & `qty_tiket >= 1`.
  2. Deteksi jenis tiket di PHP memakai **Pola F** (`date('N', strtotime($tanggal))`) ➔ ambil harga asli dari DB.
  3. Kumpulkan tiket utama + semua item tambahan dengan `qty > 0`, hitung `subtotal` & `$total_harga`.
  4. Buat `$midtrans_order_id = "ORDER-" . date('YmdHis') . "-" . rand(100, 999);`.
  5. `INSERT INTO transaksi` (`sumber='online'`, `status='menunggu'`, `kode_tiket=NULL`, `id_user=NULL`, dll.) via `mysqli_prepare()`, ambil `$id_transaksi = mysqli_insert_id($conn)`, lalu loop `INSERT INTO detail_transaksi`.
  6. Redirect ke `bayar.php?order_id=...`.
- **Checklist Uji Coba:**
  - [ ] Pesan 2 tiket + 1 ban ➔ masuk 1 baris di `transaksi` (`status='menunggu'`, `id_user=NULL`) & 2 baris di `detail_transaksi`.
- **Perintah Git:**
  ```bash
  git add proses_pesan.php
  git commit -m "feat(checkout): buat proses validasi server dan simpan pesanan online"
  ```
- **Cek Pemahaman:** *Kenapa server PHP wajib menghitung ulang total harga meskipun JavaScript sudah menghitungnya?*

</details>

<details>
<summary><strong>Commit #9 — Helper Koneksi API Midtrans Sandbox (config/midtrans_helper.php)</strong></summary>

- **Target File:** `config/midtrans_helper.php` *(salin lokal `config/midtrans.php` dari `.example` berisi key Sandbox aslimu; pastikan `git status` TIDAK mendeteksi `config/midtrans.php`!)*
- **Alur Logika (Pseudocode PHP — Pola H):**
  1. `require_once __DIR__ . '/midtrans.php';`.
  2. Fungsi `mintaSnapToken($order_id, $total_harga, $nama, $no_hp)`: `POST` JSON ke `https://app.sandbox.midtrans.com/snap/v1/transactions`, kembalikan `$hasil['token']`.
  3. Fungsi `cekStatusMidtrans($order_id)`: `GET` ke `https://api.sandbox.midtrans.com/v2/{$order_id}/status`, kembalikan array hasil `json_decode`.
- **Checklist Uji Coba:**
  - [ ] `git status` bersih dari `config/midtrans.php` & ekstensi `curl` PHP aktif.
- **Perintah Git:**
  ```bash
  git add config/midtrans_helper.php
  git commit -m "feat(midtrans): buat helper curl snap token dan cek status sandbox"
  ```
- **Cek Pemahaman:** *Apa perbedaan Client Key dan Server Key pada Midtrans?*

</details>

<details>
<summary><strong>Commit #10 — Halaman Pembayaran Snap & Verifikasi Server-Side (bayar.php & proses_verifikasi_bayar.php)</strong></summary>

- **Target File:** `bayar.php`, `proses_verifikasi_bayar.php`, `assets/css/transaksi.css` (jika perlu tambahan style halaman bayar)
- **Alur Logika (Pseudocode PHP + JS):**
  1. Di `bayar.php`: query transaksi & rincian item berdasarkan `$_GET['order_id']`. Jika sudah `lunas`, langsung redirect ke `tiket.php?kode=...`. Jika masih `menunggu`, panggil `mintaSnapToken(...)`, muat `snap.js` Sandbox, pasang tombol **"Bayar Sekarang"** (`window.snap.pay(...)` ➔ `onSuccess` redirect ke `proses_verifikasi_bayar.php?order_id=...`) dan tombol sekunder *"Cek Status Pembayaran"*.
  2. Di `proses_verifikasi_bayar.php`: jika sudah `lunas` + punya kode, langsung redirect ke `tiket.php` (anti dobel saat refresh). Jika belum, panggil `cekStatusMidtrans($order_id)`:
     - Jika `'settlement'` / `'capture'`: generate `kode_tiket` (`"TS-" . date('Ymd', strtotime($tgl)) . "-" . strtoupper(substr(uniqid(), -4))`), `UPDATE transaksi SET status = 'lunas', kode_tiket = ? WHERE id = ?`, lalu redirect ke `tiket.php?kode=...`.
     - Jika `'pending'` atau `'expire'/'cancel'/'deny'`: kembali ke `bayar.php` dengan pesan status yang sesuai (tetap `'menunggu'` agar bisa bayar ulang / buat pesanan baru).
- **Checklist Uji Coba:**
  - [ ] Uji bayar pakai Midtrans Payment Simulator ➔ status di DB berubah menjadi `lunas` dan `kode_tiket` terbit otomatis!
- **Perintah Git:**
  ```bash
  git add bayar.php proses_verifikasi_bayar.php
  git commit -m "feat(midtrans): buat halaman pembayaran snap dan verifikasi status server-side"
  ```
- **Cek Pemahaman:** *Mengapa status `lunas` tidak boleh diubah langsung lewat callback JavaScript `onSuccess` tanpa verifikasi ke server Midtrans?*

</details>

<details>
<summary><strong>Commit #11 — Halaman Kartu E-Ticket 1-Hari & Cetak PDF (tiket.php)</strong></summary>

- **Target File:** `tiket.php`, `assets/css/transaksi.css` (`@media print` kartu e-ticket)
- **Alur Logika (Pseudocode PHP + CSS):**
  1. Query `transaksi` dari `$_GET['kode']` + rincian item (`JOIN detail_transaksi + layanan`).
  2. Deteksi status kadaluarsa di PHP: jika `status === 'lunas' && tanggal_kunjungan < date('Y-m-d')` ➔ tampilkan badge **Kadaluarsa**.
  3. Tampilkan Kode Tiket besar, tanggal berlaku 1 hari, rincian item, total bayar, tombol **"Cetak / Simpan PDF"** (`window.print()`), dan `@media print` (**Pola G**).
- **Checklist Uji Coba:**
  - [ ] Buka `tiket.php?kode=...` ➔ preview print bersih tanpa tombol/menu navigasi.
- **Perintah Git:**
  ```bash
  git add tiket.php
  git commit -m "feat(eticket): buat halaman kartu e-ticket 1 hari dan fitur cetak pdf"
  ```
- **Cek Pemahaman:** *Bagaimana `tiket.php` mendeteksi tiket kadaluarsa tanpa perlu skrip otomatis (cron job) di server?*

</details>

---

## TAHAP 3: Loket Verifikasi Kode & Transaksi Walk-in Multi-Item (Commit #12 – #16)
*(Tips: jalankan `git pull origin main` begitu PR Auth dari Job 2 sudah masuk `main` supaya `cek_session.php` asli langsung aktif!)*

<details>
<summary><strong>Commit #12 — Form Cek Kode Tiket & Deteksi 6 Kondisi Status (admin/verifikasi.php)</strong></summary>

- **Target File:** `admin/verifikasi.php`, `admin/assets/job1.css`
- **Kontrak Wajib:** Baris 1 wajib `require_once 'cek_session.php';` & `require_once '../config/koneksi.php';`, bungkus dengan `header_admin.php` & `footer_admin.php`. Setelah struktur HTML form & kartu selesai ditulis, tambahkan style komponen (kartu verifikasi, input cek kode, tombol, alert, dan badge status) ke `admin/assets/job1.css`.
- **Alur Logika (Pseudocode PHP):**
  1. Form `GET` input `kode` + tombol *"Cek Kode"*.
  2. Query `transaksi` (plus `LEFT JOIN users u ON t.id_user = u.id` untuk nama verifikator bila sudah dipakai) & `detail_transaksi JOIN layanan`.
  3. Tampilkan 1 dari **6 kondisi jelas**: (1) Tidak ditemukan, (2) Belum lunas (`menunggu`), (3) Sudah pernah dipakai (`terpakai`), (4) Kadaluarsa (`lunas` & `< hari ini`), (5) Belum waktunya (`lunas` & `> hari ini`), atau (6) **TIKET VALID — SIAP MASUK** beserta daftar item yang harus diserahkan kasir!
- **Checklist Uji Coba:**
  - [ ] Cari kode tiket valid hari ini ➔ muncul status VALID & daftar item.
- **Perintah Git:**
  ```bash
  git add admin/verifikasi.php admin/assets/job1.css
  git commit -m "feat(verifikasi): buat form cek kode tiket dan deteksi 6 kondisi status"
  ```
- **Cek Pemahaman:** *Mengapa di layar verifikasi kasir penting menampilkan rincian `detail_transaksi`, bukan cuma status "Valid"?*

</details>

<details>
<summary><strong>Commit #13 — Aksi Redeem Kode Tiket Anti Double Redeem (admin/verifikasi.php)</strong></summary>

- **Target File:** `admin/verifikasi.php`
- **Alur Logika (Pseudocode PHP):**
  1. Pada kondisi **TIKET VALID**, tampilkan tombol `<form method="POST">` **"Konfirmasi Masuk / Redeem Tiket"** (dengan `confirm()` JS).
  2. Saat POST: jalankan `UPDATE transaksi SET status = 'terpakai', id_user = ? WHERE id = ? AND status = 'lunas' AND tanggal_kunjungan = CURDATE()`.
  3. Cek `mysqli_affected_rows($conn) > 0` untuk menampilkan notifikasi sukses/gagal.
- **Checklist Uji Coba:**
  - [ ] Klik Redeem ➔ sukses; cari kode yang sama lagi ➔ langsung ditolak dengan status **"SUDAH PERNAH DIPAKAI"**!
- **Perintah Git:**
  ```bash
  git add admin/verifikasi.php
  git commit -m "feat(verifikasi): tambah aksi redeem tiket dengan proteksi anti double redeem"
  ```
- **Cek Pemahaman:** *Kenapa klausa `AND status = 'lunas' AND tanggal_kunjungan = CURDATE()` tetap ditulis di query `UPDATE`?*

</details>

<details>
<summary><strong>Commit #14 — Form Transaksi Walk-in Multi-Item & JS Subtotal (admin/transaksi/tambah.php)</strong></summary>

- **Target File:** `admin/transaksi/tambah.php`, `admin/assets/job1.css`
- **Kontrak Wajib:**
  - Baris 1 wajib `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`.
  - Ambil seluruh layanan aktif (`SELECT * FROM layanan WHERE is_active = 1 ORDER BY kategori, nama`).
  - Setelah HTML form & tabel walk-in selesai ditulis, tambahkan style tabel dan tombolnya ke `admin/assets/job1.css`.
- **Alur Logika (HTML + JS):**
  1. `<form action="proses_tambah.php" method="POST" id="form-walkin">`: `nama_pengunjung` (opsional agar antrean loket cepat), `no_hp` (opsional), `tanggal_kunjungan` (default hari ini).
  2. Tabel multi-item: setiap baris menampilkan nama layanan, kategori, harga (`data-harga`), input `name="qty[<?= $row['id']; ?>]"` (`min="0" value="0"`), dan sel subtotal baris.
  3. JS: hitung subtotal per baris + **Grand Total** real-time saat angka diketik, serta validasi `submit` (minimal 1 item `qty > 0`).
- **Checklist Uji Coba:**
  - [ ] Isi `2` tiket + `1` ban ➔ subtotal & grand total otomatis akurat; submit saat semua `0` ➔ ditolak JS.
- **Perintah Git:**
  ```bash
  git add admin/transaksi/tambah.php admin/assets/job1.css
  git commit -m "feat(walkin): buat form transaksi walk-in multi-item dengan js subtotal dan validasi"
  ```
- **Cek Pemahaman:** *Kenapa input jumlah memakai format nama array `qty[id_layanan]`?*

</details>

<details>
<summary><strong>Commit #15 — Proses Simpan Transaksi Walk-in Multi-Item (admin/transaksi/proses_tambah.php)</strong></summary>

- **Target File:** `admin/transaksi/proses_tambah.php`
- **Kontrak Wajib:** Hitung ulang harga & total di PHP dari tabel `layanan`; status langsung `'terpakai'`, sumber `'walkin'`, `id_user = $_SESSION['id_user']`; bila `nama_pengunjung` atau `no_hp` kosong, simpan `NULL`.
- **Alur Logika (Pseudocode PHP):**
  1. Loop `$_POST['qty']`: untuk setiap `$id_layanan => $qty` di mana `(int)$qty > 0`, ambil harga asli dari tabel `layanan` (`is_active = 1`), hitung `subtotal`, masukkan ke array `$items[]`, akumulasi `$total_harga`.
  2. Jika `$items` kosong ➔ kembali ke `tambah.php?error=1`.
  3. Generate `kode_tiket` (`TS-YYYYMMDD-XXXX`), `INSERT INTO transaksi`, ambil `$id_transaksi = mysqli_insert_id($conn)`, lalu loop `INSERT INTO detail_transaksi` dengan *price snapshot* `harga_satuan`.
  4. Redirect langsung ke `detail.php?id=<?= $id_transaksi; ?>&baru=1` (halaman Detail & Cetak Struk milik Job 2!).
- **Checklist Uji Coba:**
  - [ ] Simpan 1 transaksi walk-in 2 item ➔ masuk 1 baris di `transaksi` (dengan `id_user` petugas login) & 2 baris di `detail_transaksi`, lalu langsung membuka `detail.php`!
- **Perintah Git:**
  ```bash
  git add admin/transaksi/proses_tambah.php
  git commit -m "feat(walkin): buat proses simpan transaksi walk-in multi-item ke header dan detail"
  ```
- **Cek Pemahaman:** *Apa peran `mysqli_insert_id($conn)` saat menyimpan 1 transaksi yang memiliki beberapa item?*

</details>

<details>
<summary><strong>Commit #16 — Integrasi Layout Publik, Export Final .sql, & Dokumentasi README.md (+ PR Final!)</strong></summary>

- **Target File:** `pesan_tiket.php`, `assets/css/transaksi.css`, `database/db_tirta_sentul.sql`, `README.md`
- **Alur Kerja:**
  1. Jalankan `git pull origin main` agar file Job 2 & Job 3 sudah masuk lokal.
  2. Pastikan `pesan_tiket.php` memakai `include 'includes/header.php';` & `footer.php` hasil Job 3.
  3. Export ulang `database/db_tirta_sentul.sql` yang bersih lengkap dengan contoh transaksi.
  4. Lengkapi `README.md`: cara import `.sql`, cara menyalin `config/midtrans.example.php` menjadi `config/midtrans.php`, akun demo, serta deskripsi modul Job 1.
  5. Ambil screenshot Laporan PDF: ERD Designer phpMyAdmin, `pesan_tiket.php`, Popup Midtrans, `tiket.php`, `admin/verifikasi.php`, dan `admin/transaksi/tambah.php`.
- **Perintah Git & PR Final:**
  ```bash
  git pull origin main
  git add pesan_tiket.php database/db_tirta_sentul.sql README.md
  git commit -m "docs(job1): sinkronisasi layout publik, ekspor sql final, dan dokumentasi readme"
  git push -u origin feat/job1-transaksi-midtrans
  ```
  *Buka GitHub ➔ buat Pull Request ke `main` ➔ Review & Merge!*

</details>

---

## TAHAP 4: Persiapan Presentasi & Latihan *Live Coding* (Bobot 20% Individu)

### A. 6 Pertanyaan Kritis yang Paling Mungkin Ditanyakan Dosen kepadamu
1. Jelaskan relasi seluruh 6 tabel di database dan mengapa kolom `harga_satuan` disimpan ulang di `detail_transaksi`?
2. Bagaimana sistem mendeteksi tarif Weekday vs Weekend secara otomatis baik di JavaScript maupun di server PHP?
3. Jelaskan alur integrasi Midtrans Sandbox di PHP Native (`cURL`, Snap Token, dan verifikasi status *server-side*) serta cara menjaga Server Key tidak bocor ke GitHub!
4. Bagaimana sistem menjamin 1 kode tiket hanya berlaku tepat 1 hari dan mustahil di-*redeem* dua kali?
5. Jelaskan alur penyimpanan transaksi Walk-in multi-item ke `transaksi` dan `detail_transaksi` memakai `mysqli_insert_id($conn)`!
6. Mengapa di proyek ini CSS panel admin dipisah menjadi `admin.css` (layout shell) dan `job1/2/3.css` (komponen halaman per job)?

### B. 3 Latihan Modifikasi Langsung (*Live Coding* — Target 3 Menit per Soal)
1. **Latihan 1:** *"Ubah aturan hari libur supaya hari Jumat juga otomatis memakai tarif Weekend!"*
2. **Latihan 2:** *"Tambahkan diskon 10% di `proses_pesan.php` apabila pengunjung membeli 5 tiket masuk atau lebih!"*
3. **Latihan 3:** *"Di `admin/verifikasi.php`, tampilkan waktu pemesanan (`created_at`) pada kartu hasil pencarian kode tiket!"*
