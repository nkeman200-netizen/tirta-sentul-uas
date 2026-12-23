# BLUEPRINT PROYEK — Tirta Sentul Waterpark & Hall Cilacap (UAS)

> **Profil FORGE:** `practice` (*Read-Only Coach — 100% Ketik Manual oleh Mahasiswa*)  
> **Rujukan Detail & Kamus Pola Lengkap:** [panduan/BLUEPRINT_BERSAMA.md](panduan/BLUEPRINT_BERSAMA.md)

---

## 1. Ringkasan Tugas & Batasan
- **Studi Kasus:** Lanjutan proyek UTS *Tirta Sentul Waterpark & Hall Cilacap* (Pemrograman Web Dasar — 3 anggota).
- **Fitur Utama:** Guest Checkout Tiket Online (Midtrans Sandbox + e-ticket 1 hari), Verifikasi & Redeem Kode Kasir, Transaksi Walk-in Multi-Item, Login/Dashboard/Riwayat `JOIN`/Cetak Struk, serta CRUD Master Layanan, CMS Fasilitas (Upload Foto), dan Pengaturan Situs.
- **Stack Diizinkan:** HTML5, CSS3 Murni, JavaScript Vanilla, PHP Native, MySQL (**MySQLi Prosedural** dengan `mysqli_prepare()` & `password_hash()`).
- **3 Fungsi Tambahan:** `$_FILES` / `move_uploaded_file()`, `date()` / `strtotime()`, dan `cURL` PHP (Midtrans Sandbox).
- **Batasan Wajib:** Dilarang framework, minimal **10 commit bermakna** per anggota di GitHub, seluruh kode ditulis manual oleh mahasiswa. Output HTML cukup dibungkus `htmlspecialchars($nilai)`.

---

## 2. Pembagian 3 Job & Zonasi File Anti-Konflik

| Job | Folder Panduan & Tutor Web | Branch Utama | Target | Area File Eksklusif |
| :--- | :--- | :--- | :---: | :--- |
| **Job 1** | `panduan/job-1-fondasi-transaksi-midtrans/` | `feat/job1-fondasi` -> `feat/job1-transaksi-midtrans` | 16 commit | `.gitignore`, `database/db_tirta_sentul.sql`, `config/*`, `assets/css/transaksi.css`, `assets/js/transaksi.js`, `admin/assets/admin.css` (Epik 0), `admin/assets/job1.css`, `admin/layout/*`, `pesan_tiket.php`, `proses_pesan.php`, `bayar.php`, `proses_verifikasi_bayar.php`, `tiket.php`, `admin/verifikasi.php`, `admin/transaksi/tambah.php`, `admin/transaksi/proses_tambah.php` |
| **Job 2** | `panduan/job-2-auth-dashboard-riwayat/` | `feat/job2-auth` -> `feat/job2-dashboard-riwayat` | 11 commit | `admin/assets/job2.css`, `admin/login.php`, `admin/logout.php`, `admin/cek_session.php`, `admin/dashboard.php`, `admin/transaksi/index.php`, `admin/transaksi/detail.php` |
| **Job 3** | `panduan/job-3-master-cms-publik/` | `feat/job3-master-cms-publik` | 13 commit | `includes/header.php`, `includes/footer.php`, `index.php`, `tentang.php`, `fasilitas.php`, `assets/js/script.js` (update kecil), `assets/images/fasilitas/`, `admin/assets/job3.css`, `admin/layanan/*`, `admin/fasilitas/*`, `admin/pengaturan.php` |

---

## 3. Kontrak 6 Tabel Database (`db_tirta_sentul`)
1. **`users`** — `id`, `nama_lengkap`, `username` (`UNIQUE`), `password` (`password_hash`).
2. **`layanan`** — `id`, `nama`, `kategori` (`ENUM('tiket_weekend','tiket_weekday','tambahan')`), `harga`, `satuan`, `is_active` (`1`/`0`).
3. **`transaksi`** — `id`, `kode_tiket` (`UNIQUE NULL`), `sumber` (`online`/`walkin`), `nama_pengunjung`, `no_hp`, `tanggal_kunjungan`, `total_harga`, `status` (`menunggu`/`lunas`/`terpakai`), `midtrans_order_id`, `id_user` (`FK -> users.id ON DELETE SET NULL`), `created_at`.
4. **`detail_transaksi`** — `id`, `id_transaksi` (`FK -> transaksi.id ON DELETE CASCADE`), `id_layanan` (`FK -> layanan.id ON DELETE RESTRICT`), `qty`, `harga_satuan` (*price snapshot*), `subtotal`.
5. **`fasilitas`** — `id`, `nama`, `deskripsi_singkat`, `deskripsi_detail`, `gambar`.
6. **`pengaturan`** — `id = 1`, `jadwal_operasional`, `alamat`, `no_wa`, `link_maps`.

---

## 4. Aturan Bisnis & Keamanan Inti
- **Akses (`3A`):** Footer publik tidak memuat link Login Admin. Semua halaman `/admin/` selain `login.php` wajib `require_once cek_session.php` di baris pertama dan `exit;` setelah `header("Location: ...")`.
- **Session Wajib:** `$_SESSION['id_user']`, `$_SESSION['nama_lengkap']`, `$_SESSION['username']`.
- **Anti SQL Injection & XSS:** Semua query berparameter wajib `mysqli_prepare()`; semua output teks DB wajib `htmlspecialchars($nilai)`.
- **Tarif Otomatis:** PHP `date('N', strtotime($tgl))` (`1–5` Weekday, `6–7` Weekend); JS `new Date(tgl + 'T00:00:00').getDay()` (`0` & `6` Weekend, `1–5` Weekday). Server selalu menghitung ulang total dari tabel `layanan`.
- **Tiket 1 Hari & Anti Double Redeem:** `lunas` + tanggal lewat = *Kadaluarsa*; `lunas` + tanggal besok = *Belum Tanggal Kunjungan*; Redeem hanya sah jika `status = 'lunas'` & tanggal = hari ini (`UPDATE ... WHERE status = 'lunas'` + cek `mysqli_affected_rows() === 1`).
- **Hapus Layanan Aman (`D1-A`):** Cek `COUNT(*)` di `detail_transaksi`; jika sudah pernah dipakai, tolak hapus dan arahkan ke nonaktif (`is_active = 0`).

---

## 5. Cara Menggunakan Panduan (Dual-Channel)
- **Anggota dengan IDE Agent (Antigravity / T3 Code):** Cukup ketik `/step` untuk dipandu commit berikutnya, `/cek` untuk audit kode & keamanan, `/debug` jika menemui error, dan `/simulasi` untuk latihan tanya-jawab demo dosen.
- **Anggota dengan VS Code Biasa + AI Web (Gemini Gems / ChatGPT Projects / Claude Projects):** Buka berkas `PROMPT_TUTOR_WEB.md` di dalam folder job masing-masing (`panduan/job-X-.../PROMPT_TUTOR_WEB.md`) dan ikuti **Panduan Setup 1 Menit** di bagian atasnya.
