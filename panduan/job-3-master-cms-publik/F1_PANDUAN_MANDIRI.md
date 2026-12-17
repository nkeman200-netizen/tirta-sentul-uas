# F1 — PANDUAN LANGKAH MANDIRI: JOB 3 (MODEL R1)
## CRUD Master Layanan, CMS Fasilitas (Upload Foto) & Pengaturan Situs, serta Etalase Publik Dinamis

- **PIC (Nama Anggota):** `[Isi Nama Anggota Job 3]`
- **Rujukan Wajib:** Baca [BLUEPRINT_BERSAMA.md](../BLUEPRINT_BERSAMA.md) terlebih dahulu (kontrak 6 tabel SQL, zonasi CSS anti-konflik, aturan Git, & Kamus Pola Praktikum `L2`).
- **Area File Eksklusifmu:** `includes/header.php`, `includes/footer.php`, `index.php`, `tentang.php`, `fasilitas.php`, `assets/js/script.js` (update kecil), `admin/assets/job3.css`, `admin/layanan/` (`index.php`, `tambah.php`, `edit.php`, `hapus.php`), `admin/fasilitas/` (`index.php`, `tambah.php`, `edit.php`, `hapus.php`), `admin/pengaturan.php`.
- **Target Commit Terencana:** **13 commit bermakna** (melebihi syarat minimal 10 commit).
- **Syarat Mulai:** Tunggu **PR #1 Epik 0 dari Job 1** masuk ke branch `main` (setelah itu kamu & Job 2 langsung bisa jalan paralel di hari yang sama!).

> **Tip Baca:** Klik judul tiap langkah **Commit** di bawah untuk membuka/melipat (*collapse*) instruksi detailnya!  
> **Aturan CSS Anti-Konflik & Alur HTML ➔ CSS:** Jangan mengedit `admin/assets/admin.css` (yang hanya berisi layout shell sidebar/topbar). Tulis HTML halaman terlebih dahulu, lalu tambahkan CSS komponen yang langsung dipakai halamanmu (card, tabel, badge aktif/nonaktif, input form, tombol aksi, alert, pratinjau thumbnail fasilitas, & lebar form CMS) di **`admin/assets/job3.css`**!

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
   - Buka phpMyAdmin / Navicat / HeidiSQL, import `database/db_tirta_sentul.sql`.
   - Pastikan 6 tabel terisi lengkap dengan data awal (*seed*).
4. **Buat Branch Fiturmu:**
   ```bash
   git checkout -b feat/job3-master-cms-publik
   ```

---

## TAHAP 1: Layout Publik & CRUD Master Layanan (Commit #1 – #5)

<details>
<summary><strong>Commit #1 — Header & Footer Publik Dinamis (includes/header.php & includes/footer.php)</strong></summary>

- **Target File:** `includes/header.php`, `includes/footer.php`
- **Kontrak Wajib:**
  - Diangkat dari struktur `<header>` dan `<footer>` proyek UTS, lalu menarik data `SELECT * FROM pengaturan WHERE id = 1`.
  - Di `includes/header.php`, muat stylesheet dari `assets/css/style.css` (`<link rel="stylesheet" href="assets/css/style.css">`); di `includes/footer.php`, muat skrip dari `assets/js/script.js` (`<script src="assets/js/script.js"></script>`).
  - Menu navigasi di `includes/header.php`: `index.php` (Beranda), `tentang.php` (Tentang Kami), `fasilitas.php` (Fasilitas), `pesan_tiket.php` (Pesan Tiket), plus tombol kanan CTA (**Pesan Tiket** / **Petunjuk Rute**).
  - **ATURAN KERAS:** Di `includes/footer.php`, **TIDAK BOLEH ADA tautan "Login Admin/Petugas"** (petugas masuk langsung via URL `/admin/login.php`). Cukup tampilkan Jadwal Operasional (`jadwal_operasional`), Alamat, No. WhatsApp (`https://wa.me/...`), dan Link Google Maps dari tabel `pengaturan`.
- **Checklist Uji Coba:**
  - [ ] Tidak ada error PHP saat di-`include` dari file root.
- **Perintah Git:**
  ```bash
  git add includes/header.php includes/footer.php
  git commit -m "feat(layout): pecah header dan footer publik dinamis terhubung tabel pengaturan"
  ```
- **Cek Pemahaman:** *Kenapa header dan footer kita pecah ke folder `includes/` dengan `include`, padahal di proyek UTS dulu ditulis ulang di setiap file HTML?*

</details>

<details>
<summary><strong>Commit #2 — Daftar Master Layanan (admin/layanan/index.php & job3.css)</strong></summary>

- **Target File:** `admin/layanan/index.php`, `admin/assets/job3.css`
- **Kontrak Wajib:**
  - Baris pertama WAJIB `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`, bungkus dengan `header_admin.php` & `footer_admin.php`.
- **Alur Logika (Pseudocode PHP + CSS):**
  1. Query `SELECT * FROM layanan ORDER BY kategori, nama`.
  2. Tampilkan tombol **"+ Tambah Layanan"** (`tambah.php`) dan area pesan flash (`$_GET['pesan']` / `$_GET['error']`).
  3. Tampilkan tabel `.table-admin`: No, Nama Layanan, Kategori (`Tiket Weekday`/`Tiket Weekend`/`Layanan Tambahan`), Harga (`Rp ...`), Satuan, Badge Status (`Aktif` / `Nonaktif`), serta tombol **Edit** & **Hapus** (`onclick="return confirm(...)"` — **Pola G**).
  4. Setelah HTML tabel selesai ditulis, tambahkan styling `.card`, `.table-admin`, tombol aksi, alert, serta `.badge-aktif` / `.badge-nonaktif` di `admin/assets/job3.css`.
- **Checklist Uji Coba:**
  - [ ] Seluruh data seed `layanan` tampil rapi dengan badge status Aktif/Nonaktif.
- **Perintah Git:**
  ```bash
  git add admin/layanan/index.php admin/assets/job3.css
  git commit -m "feat(layanan): buat halaman daftar master layanan dan konfirmasi hapus js"
  ```
- **Cek Pemahaman:** *Mengapa di `admin/layanan/index.php` kita menulis `../cek_session.php` (1 tingkat ke atas), sedangkan untuk koneksi menulis `../../config/koneksi.php` (2 tingkat ke atas)?*

</details>

<details>
<summary><strong>Commit #3 — Form & Proses Tambah Layanan (admin/layanan/tambah.php & job3.css)</strong></summary>

- **Target File:** `admin/layanan/tambah.php`, `admin/assets/job3.css`
- **Kontrak Wajib:**
  - Wajib `mysqli_prepare()` (**Pola B**).
  - Nilai `<select name="kategori">` hanya boleh: `'tiket_weekday'`, `'tiket_weekend'`, `'tambahan'`.
- **Alur Logika (Pseudocode PHP + JS + CSS):**
  1. Form `POST`: `nama`, `kategori`, `harga` (`type="number" min="1000"`), `satuan`.
  2. Tambahkan style form (`.form-group`, input/select/textarea) di `admin/assets/job3.css` setelah HTML form dibuat.
  3. Validasi JS sederhana (tolak bila nama kosong atau harga <= 0).
  4. Saat POST diterima: validasi ulang di PHP, lalu `INSERT INTO layanan (nama, kategori, harga, satuan, is_active) VALUES (?, ?, ?, ?, 1)`.
  5. Redirect ke `index.php?pesan=ditambah` + `exit;`.
- **Checklist Uji Coba:**
  - [ ] Tambah 1 layanan baru (mis. "Sewa Kacamata Renang" Rp 15.000) ➔ tersimpan di DB & muncul di daftar.
- **Perintah Git:**
  ```bash
  git add admin/layanan/tambah.php admin/assets/job3.css
  git commit -m "feat(layanan): tambah form dan proses simpan master layanan baru"
  ```
- **Cek Pemahaman:** *Apa yang terjadi jika nilai `<option value="...">` pada dropdown kategori tidak sesuai daftar `ENUM` di MySQL?*

</details>

<details>
<summary><strong>Commit #4 — Form & Proses Edit Layanan + Status Aktif/Nonaktif (admin/layanan/edit.php)</strong></summary>

- **Target File:** `admin/layanan/edit.php`
- **Kontrak Wajib:** Sediakan pilihan ubah **`is_active`** (`1 = Aktif`, `0 = Nonaktif`) untuk aturan `D1-A`.
- **Alur Logika (Pseudocode PHP):**
  1. Ambil `$id = (int) ($_GET['id'] ?? 0);` lalu `SELECT * FROM layanan WHERE id = ?`. Jika tidak ada, redirect ke `index.php`.
  2. Isi nilai form dari data lama (`htmlspecialchars(...)` & atribut `selected`).
  3. Saat POST: validasi input, jalankan `UPDATE layanan SET nama = ?, kategori = ?, harga = ?, satuan = ?, is_active = ? WHERE id = ?`.
  4. Redirect ke `index.php?pesan=diubah` + `exit;`.
- **Checklist Uji Coba:**
  - [ ] Ubah status 1 layanan jadi **Nonaktif** ➔ badge berubah dan hilang dari form pemesanan!
- **Perintah Git:**
  ```bash
  git add admin/layanan/edit.php
  git commit -m "feat(layanan): buat form edit layanan beserta pengubah status aktif nonaktif"
  ```
- **Cek Pemahaman:** *Kenapa kita menyediakan opsi `Nonaktif` (`is_active = 0`) padahal sudah ada tombol Hapus?*

</details>

<details>
<summary><strong>Commit #5 — Proses Hapus Aman Master Layanan (admin/layanan/hapus.php — Aturan D1-A)</strong></summary>

- **Target File:** `admin/layanan/hapus.php`, `admin/layanan/index.php`
- **Kontrak Wajib:** Wajib cek relasi di tabel `detail_transaksi` **SEBELUM** menjalankan `DELETE`!
- **Alur Logika (Pseudocode PHP):**
  1. Baris pertama `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`.
  2. Ambil `$id = (int) ($_GET['id'] ?? 0);`.
  3. Jalankan `SELECT COUNT(*) AS total FROM detail_transaksi WHERE id_layanan = ?`.
  4. Jika `$total > 0`: **JANGAN `DELETE`** ➔ redirect ke `index.php?error=dipakai` (tampilkan pesan ramah menyarankan klik **Edit** lalu ubah status ke **Nonaktif**).
  5. Jika `$total === 0`: jalankan `DELETE FROM layanan WHERE id = ?` ➔ redirect ke `index.php?pesan=dihapus`.
- **Checklist Uji Coba:**
  - [ ] Hapus layanan baru yang belum ditransaksikan ➔ berhasil terhapus.
  - [ ] Hapus layanan yang sudah ada di `detail_transaksi` ➔ tidak error SQL, muncul peringatan ramah menyarankan **Nonaktifkan**!
- **Perintah Git:**
  ```bash
  git add admin/layanan/hapus.php admin/layanan/index.php
  git commit -m "feat(layanan): tambah proses hapus aman dengan pengecekan relasi detail_transaksi"
  ```
- **Cek Pemahaman:** *Apa yang terjadi jika kita langsung menjalankan `DELETE FROM layanan` tanpa mengecek `detail_transaksi` terlebih dahulu?*

</details>

---

## TAHAP 2: CMS Fasilitas (Upload Foto) & Pengaturan Situs (Commit #6 – #9)

<details>
<summary><strong>Commit #6 — Daftar CMS Fasilitas & Pratinjau Foto (admin/fasilitas/index.php & job3.css)</strong></summary>

- **Target File:** `admin/fasilitas/index.php`, `admin/assets/job3.css`
- **Kontrak Wajib:** Wajib `require_once '../cek_session.php';` & `require_once '../../config/koneksi.php';`. Tambahkan gaya `.thumb-fasilitas` (ukuran rapi & `object-fit: cover`) di `admin/assets/job3.css`.
- **Alur Logika (Pseudocode PHP):**
  1. Query `SELECT * FROM fasilitas ORDER BY id DESC`.
  2. Tampilkan tabel `.table-admin`: No, Thumbnail Foto (`<img src="../../<?= htmlspecialchars($row['gambar']); ?>" class="thumb-fasilitas">`), Nama Fasilitas, Deskripsi Singkat, tombol **Edit** & **Hapus** (`confirm()` JS).
- **Checklist Uji Coba:**
  - [ ] 4 data fasilitas awal dari proyek UTS tampil lengkap dengan thumbnail fotonya (tidak gambar pecah).
- **Perintah Git:**
  ```bash
  git add admin/fasilitas/index.php admin/assets/job3.css
  git commit -m "feat(cms): buat halaman daftar fasilitas admin dengan pratinjau foto"
  ```
- **Cek Pemahaman:** *Kenapa di tag `<img>` pada `admin/fasilitas/index.php` kita menambahkan awalan `../../` sebelum mencetak `$row['gambar']`?*

</details>

<details>
<summary><strong>Commit #7 — Tambah CMS Fasilitas + Upload Foto Lokal (admin/fasilitas/tambah.php)</strong></summary>

- **Target File:** `admin/fasilitas/tambah.php`
- **Kontrak Wajib:**
  - `<form>` WAJIB memakai **`enctype="multipart/form-data"`**!
  - Validasi ekstensi (`jpg`, `jpeg`, `png`, `webp`) & ukuran maks `2 MB` (**Pola E**).
  - Simpan file ke `../../assets/images/fasilitas/` dengan nama unik, lalu simpan `"assets/images/fasilitas/" . $nama_file_baru` ke kolom `gambar`.
- **Alur Logika (Pseudocode PHP):**
  1. Form: `nama`, `deskripsi_singkat`, `deskripsi_detail` (`textarea`), `foto` (`<input type="file" accept="image/*" required>`).
  2. Saat POST: validasi teks tidak kosong, cek `$_FILES['foto']['error'] === 0`, validasi ekstensi & ukuran, pindahkan dengan `move_uploaded_file()`, lalu `INSERT INTO fasilitas` memakai `mysqli_prepare()`.
  3. Redirect ke `index.php?pesan=ditambah`.
- **Checklist Uji Coba:**
  - [ ] Unggah 1 foto baru ➔ file masuk ke `assets/images/fasilitas/` dan thumbnail muncul di daftar!
  - [ ] Coba unggah `.pdf` / `.txt` ➔ ditolak dengan pesan error rapi.
- **Perintah Git:**
  ```bash
  git add admin/fasilitas/tambah.php
  git commit -m "feat(cms): tambah form fasilitas dan proses upload foto lokal dengan validasi"
  ```
- **Cek Pemahaman:** *Kenapa nama file foto yang diunggah sebaiknya diganti menjadi nama unik (misal memakai `time()`) daripada nama file asli dari laptop user?*

</details>

<details>
<summary><strong>Commit #8 — Edit & Hapus CMS Fasilitas Aman Foto Lama (admin/fasilitas/edit.php & hapus.php)</strong></summary>

- **Target File:** `admin/fasilitas/edit.php`, `admin/fasilitas/hapus.php`
- **Kontrak Wajib:**
  - **Kasus Edit Tanpa Ganti Foto:** Jika `$_FILES['foto']['error'] === 4` (`UPLOAD_ERR_NO_FILE`), **pertahankan path foto lama** agar gambar tidak hilang!
  - Hapus file lama dengan `unlink()` **HANYA** jika path-nya berada di dalam `assets/images/fasilitas/` (jangan hapus gambar bawaan UTS di `assets/images/`!).
- **Alur Logika (Pseudocode PHP):**
  1. Di `edit.php`: tampilkan pratinjau foto sekarang + input file opsional. Saat POST, proses upload hanya jika ada file baru; jalankan `UPDATE fasilitas`.
  2. Di `hapus.php`: `SELECT gambar` dulu, hapus file fisik jika di folder `assets/images/fasilitas/` & `file_exists()`, lalu `DELETE FROM fasilitas WHERE id = ?`.
- **Checklist Uji Coba:**
  - [ ] Edit judul fasilitas **tanpa pilih foto** ➔ judul berubah, foto lama tetap utuh!
  - [ ] Hapus fasilitas uji coba dari Commit #7 ➔ baris hilang dari DB & file fotonya bersih dari folder `fasilitas/`.
- **Perintah Git:**
  ```bash
  git add admin/fasilitas/edit.php admin/fasilitas/hapus.php
  git commit -m "feat(cms): buat fitur edit fasilitas aman foto lama dan hapus fasilitas"
  ```
- **Cek Pemahaman:** *Apa arti `$_FILES['foto']['error'] === 4` saat menangani form edit?*

</details>

<details>
<summary><strong>Commit #9 — CMS Pengaturan Situs 1 Halaman (admin/pengaturan.php)</strong></summary>

- **Target File:** `admin/pengaturan.php`, `admin/assets/job3.css`
- **Kontrak Wajib:** Hanya 1 halaman form `UPDATE` untuk baris tunggal `id = 1` (tanpa tambah/hapus).
- **Alur Logika (Pseudocode PHP):**
  1. Baris pertama `require_once 'cek_session.php';` & `require_once '../config/koneksi.php';`.
  2. Jika POST: ambil `jadwal_operasional`, `alamat`, `no_wa`, `link_maps`, validasi tidak kosong, jalankan `UPDATE pengaturan SET jadwal_operasional = ?, alamat = ?, no_wa = ?, link_maps = ? WHERE id = 1`.
  3. Query `SELECT * FROM pengaturan WHERE id = 1` untuk mengisi kotak form + tampilkan notifikasi sukses setelah simpan.
- **Checklist Uji Coba:**
  - [ ] Ubah jadwal operasional ➔ simpan ➔ refresh halaman ➔ data baru tersimpan dan langsung terlihat di footer publik!
- **Perintah Git:**
  ```bash
  git add admin/pengaturan.php admin/assets/job3.css
  git commit -m "feat(cms): buat halaman pengaturan situs untuk jadwal operasional, alamat, wa, dan maps"
  ```
- **Cek Pemahaman:** *Mengapa tabel `pengaturan` cukup 1 baris tetap (`id = 1`) dan tidak dibuatkan tombol Tambah/Hapus?*

</details>

---

## TAHAP 3: Upgrade Etalase Publik UTS Menjadi Dinamis (Commit #10 – #13)

<details>
<summary><strong>Commit #10 — Beranda Publik Dinamis (index.php)</strong></summary>

- **Target File:** `index.php`
- **Kontrak Wajib:**
  - Diangkat dari `index.html` UTS, mengganti `<header>` & `<footer>` statis dengan `include 'includes/header.php';` & `footer.php`.
  - Tarik cuplikan HTM Weekday & Weekend otomatis dari `layanan` (`WHERE is_active = 1`), jadwal operasional & link Maps dari `pengaturan`, dan arahkan tombol CTA utama ke `pesan_tiket.php`!
- **Checklist Uji Coba:**
  - [ ] Ubah harga Weekday di `admin/layanan/` lalu buka `index.php` ➔ harga di Beranda otomatis ikut berubah!
- **Perintah Git:**
  ```bash
  git add index.php
  git commit -m "feat(publik): konversi beranda uts ke index.php dinamis dari tabel layanan dan pengaturan"
  ```
- **Cek Pemahaman:** *Apa manfaat pola Single Source of Truth saat `index.php` menarik harga langsung dari tabel `layanan`?*

</details>

<details>
<summary><strong>Commit #11 — Halaman Tentang Kami Statis (tentang.php) & Update Navigasi Aktif (assets/js/script.js)</strong></summary>

- **Target File:** `tentang.php`, `assets/js/script.js`
- **Kontrak Wajib:**
  - Konten *Tentang Kami* dari `tentang.html` UTS dibiarkan **statis**, hanya memakai `include 'includes/header.php';` & `footer.php`.
  - Di `assets/js/script.js` baris 18 (bawaan UTS), ubah `currentFile = "index.html";` menjadi `currentFile = "index.php";` supaya highlight menu navigasi aktif jalan mulus pada halaman `.php`!
- **Checklist Uji Coba:**
  - [ ] Buka `index.php`, `tentang.php`, `fasilitas.php` ➔ toggle Visi Misi jalan dan garis bawah menu aktif pindah sesuai halaman!
- **Perintah Git:**
  ```bash
  git add tentang.php assets/js/script.js
  git commit -m "feat(publik): konversi tentang kami statis ke php dan perbarui navigasi aktif script.js"
  ```
- **Cek Pemahaman:** *Kenapa di `assets/js/script.js` kita perlu mengubah `"index.html"` menjadi `"index.php"` saat pengguna membuka URL folder root?*

</details>

<details>
<summary><strong>Commit #12 — Katalog Fasilitas & Daftar Harga Publik Dinamis (fasilitas.php)</strong></summary>

- **Target File:** `fasilitas.php`
- **Kontrak Wajib:**
  - Diangkat dari `fasilitas.html` UTS memakai `includes/header.php` & `footer.php`.
  - **Katalog Wahana:** Loop `SELECT * FROM fasilitas` menggunakan struktur `.facility-card` UTS (`src`, `alt` & `<h3>` dari `nama`, `deskripsi_singkat`, dan atribut `data-info="<?= htmlspecialchars($f['deskripsi_detail']) ?>"` agar tombol *Detail Fasilitas* di `assets/js/script.js` tetap jalan!).
  - **Daftar Harga Lengkap (`5A-1`):** Loop `SELECT * FROM layanan WHERE is_active = 1` sehingga HTM Weekday, Weekend, dan layanan sewa tambahan 100% sinkron dengan database, dilengkapi tombol **"Pesan Tiket Sekarang"** ke `pesan_tiket.php`.
- **Checklist Uji Coba:**
  - [ ] Tambah 1 fasilitas di admin ➔ langsung muncul sebagai kartu baru di `fasilitas.php`!
  - [ ] Nonaktifkan 1 layanan di admin ➔ langsung hilang dari daftar harga `fasilitas.php`!
- **Perintah Git:**
  ```bash
  git add fasilitas.php
  git commit -m "feat(publik): hubungkan katalog fasilitas dan daftar harga publik ke database"
  ```
- **Cek Pemahaman:** *Kenapa kita tetap wajib membungkus `$f['deskripsi_detail']` dengan `htmlspecialchars()` di dalam atribut `data-info="..."`?*

</details>

<details>
<summary><strong>Commit #13 — Kontribusi README.md & Bukti Screenshot Laporan PDF (+ PR Final!)</strong></summary>

- **Target File:** `README.md`
- **Alur Kerja:**
  1. Jalankan `git pull origin main` untuk menyelaraskan pembaruan dari Job 1 & Job 2.
  2. Tambahkan dokumentasi modulmu di `README.md` (CRUD Master Layanan + Hapus Aman, CMS Fasilitas Upload Foto, CMS Pengaturan Situs, & Etalase Publik Dinamis).
  3. Ambil screenshot Laporan PDF: Beranda & Fasilitas Publik Dinamis, Daftar & Form CRUD Layanan, Pesan Tolak Hapus Layanan Berelasi, Form Upload Foto Fasilitas, dan Halaman Pengaturan Situs.
- **Perintah Git & PR Final:**
  ```bash
  git pull origin main
  git add README.md
  git commit -m "docs(job3): lengkapi dokumentasi modul master layanan, cms, dan publik di readme"
  git push -u origin feat/job3-master-cms-publik
  ```
  *Buka GitHub ➔ buat Pull Request ke `main` ➔ minta Ketua review & Merge!*

</details>

---

## TAHAP 4: Persiapan Presentasi & Latihan *Live Coding* (Bobot 20% Individu)

### A. 6 Pertanyaan Kritis yang Paling Mungkin Ditanyakan Dosen kepadamu
1. Jelaskan bagaimana `admin/layanan/hapus.php` melindungi riwayat transaksi agar tidak rusak saat admin mencoba menghapus layanan yang pernah dipesan!
2. Apa fungsi atribut `enctype="multipart/form-data"` dan fungsi `move_uploaded_file()` saat mengunggah foto fasilitas?
3. Bagaimana `admin/fasilitas/edit.php` memastikan foto lama tidak hilang jika admin hanya mengedit teks deskripsi?
4. Mengapa harga di `index.php` dan `fasilitas.php` langsung berubah otomatis saat kamu mengedit harga di `admin/layanan/edit.php`?
5. Bagaimana `mysqli_prepare()` mencegah serangan SQL Injection pada form tambah/edit layanan?
6. Mengapa di `includes/footer.php` tidak dipasang link login admin, dan dari mana info alamat & WhatsApp footer ditarik?

### B. 3 Latihan Modifikasi Langsung (*Live Coding* — Target 3 Menit per Soal)
1. **Latihan 1:** *"Di `admin/fasilitas/tambah.php`, ubah batas ukuran unggah foto dari maksimal 2 MB menjadi maksimal 1 MB dengan pesan error yang jelas!"*
2. **Latihan 2:** *"Di `admin/layanan/index.php`, tampilkan ringkasan jumlah total layanan berstatus Aktif di atas tabel!"*
3. **Latihan 3:** *"Di `fasilitas.php`, tambahkan tombol cepat 'Hubungi via WhatsApp' yang otomatis mengambil nomor dari tabel `pengaturan`!"*
