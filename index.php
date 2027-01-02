<?php
$page_title = 'Beranda';
include 'includes/header.php';

$stmt = mysqli_prepare($conn, "SELECT kategori, harga, satuan FROM layanan WHERE is_active = 1 AND kategori IN ('tiket_weekday', 'tiket_weekend')");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$tiket_weekday = null;
$tiket_weekend = null;
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['kategori'] === 'tiket_weekday') {
        $tiket_weekday = $row;
    } elseif ($row['kategori'] === 'tiket_weekend') {
        $tiket_weekend = $row;
    }
}
mysqli_stmt_close($stmt);
?>

  <main id="main-content">
    <!-- HERO SECTION -->
    <section class="home-hero">
      <div class="container">
        <div class="home-hero-layout">
          <div class="home-hero-content">
            <span class="home-hero-badge">🌟 Destinasi Wisata Keluarga Terbaik</span>
            <h1 class="home-hero-title">Berenang Nyaman Bebas Panas di Jantung Cilacap</h1>
            <p class="home-hero-desc">
              Rasakan sensasi kesegaran berenang dengan fasilitas kolam semi-indoor di Tirta Sentul Waterpark &amp; Hall. Dirancang khusus agar Anda dan keluarga dapat bermain air dengan sejuk, aman, dan sepenuhnya terbebas dari terik matahari.
            </p>
            <div class="home-hero-actions">
              <a href="pesan_tiket.php" class="btn btn-primary">Pesan Tiket Sekarang</a>
              <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">Petunjuk Rute</a>
            </div>
          </div>
          <div class="home-hero-visual">
            <img src="assets/images/indoor-pool.jpg" alt="Kolam Renang Semi-Indoor Tirta Sentul Cilacap" class="home-hero-img">
          </div>
        </div>
      </div>
    </section>

    <!-- KEUNGGULAN SECTION -->
    <section class="home-highlights">
      <div class="container">
        <div class="home-section-header">
          <h2 class="home-section-title">Mengapa Memilih Tirta Sentul?</h2>
          <p class="home-section-desc">Fasilitas unggulan yang kami sediakan untuk memastikan pengalaman liburan Anda tidak terlupakan.</p>
        </div>

        <div class="home-highlights-grid">
          <article class="home-card">
            <div class="home-card-icon">🏊‍♂️</div>
            <h3 class="home-card-title">Atap Semi-Indoor Bebas Terik</h3>
            <p class="home-card-desc">Berenang kapan saja tanpa takut kulit terbakar matahari. Desain atap semi-indoor kami memastikan sirkulasi udara tetap sejuk dengan pencahayaan alami yang teduh.</p>
          </article>

          <article class="home-card">
            <div class="home-card-icon">🏛️</div>
            <h3 class="home-card-title">Fasad Megah Sentul Hall</h3>
            <p class="home-card-desc">Tidak hanya wahana air, kami juga menghadirkan gedung aula serbaguna yang megah, representatif, dan cocok untuk berbagai acara istimewa Anda.</p>
          </article>

          <article class="home-card">
            <div class="home-card-icon">✨</div>
            <h3 class="home-card-title">Air Bersih &amp; Terawat Higienis</h3>
            <p class="home-card-desc">Sistem filtrasi canggih yang bekerja nonstop menjamin kualitas kejernihan dan kebersihan air kolam sehingga aman untuk kulit anak-anak maupun dewasa.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- CUPLIKAN HARGA TIKET & JAM OPERASIONAL (DINAMIS DARI DB) -->
    <section class="facility-pricing">
      <div class="container">
        <div class="home-section-header">
          <h2 class="home-section-title">Harga Tiket Masuk &amp; Jam Buka</h2>
          <p class="home-section-desc">Jam Operasional: <?= htmlspecialchars($pengaturan['jadwal_operasional']); ?></p>
        </div>

        <div class="facility-pricing-grid">
          <div class="facility-pricing-card">
            <h3>Hari Kerja (Weekday)</h3>
            <p class="price">
              <?php if ($tiket_weekday): ?>
                Rp <?= number_format($tiket_weekday['harga'], 0, ',', '.'); ?> / <?= htmlspecialchars($tiket_weekday['satuan']); ?>
              <?php else: ?>
                Tidak tersedia
              <?php endif; ?>
            </p>
          </div>
          <div class="facility-pricing-card">
            <h3>Akhir Pekan (Weekend)</h3>
            <p class="price">
              <?php if ($tiket_weekend): ?>
                Rp <?= number_format($tiket_weekend['harga'], 0, ',', '.'); ?> / <?= htmlspecialchars($tiket_weekend['satuan']); ?>
              <?php else: ?>
                Tidak tersedia
              <?php endif; ?>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="home-testimonials">
      <div class="container">
        <div class="home-section-header">
          <span class="home-testimonial-badge">⭐ 4.4 / 5.0 dari Ratusan Ulasan Google Maps</span>
          <h2 class="home-section-title">Apa Kata Pengunjung Kami?</h2>
          <p class="home-section-desc">Cerita dan kesan jujur dari para pengunjung yang telah berenang dan menghabiskan waktu di Tirta Sentul.</p>
        </div>

        <div class="home-testimonials-grid">
          <article class="home-testimonial-card">
            <div class="home-testimonial-stars" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
            <p class="home-testimonial-quote">
              "Tempat renang paling adem di Cilacap kota. Kolamnya ada atapnya jadi anak-anak gak takut gosong biarpun renang siang bolong. Ember tumpahnya seru, tiketnya murah meriah."
            </p>
            <div class="home-testimonial-author">
              <div class="home-testimonial-avatar">RK</div>
              <div class="home-testimonial-info">
                <strong class="home-testimonial-name">Rina K.</strong>
                <span class="home-testimonial-role">Pengunjung Keluarga • Google Review</span>
              </div>
            </div>
          </article>

          <article class="home-testimonial-card">
            <div class="home-testimonial-stars" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
            <p class="home-testimonial-quote">
              "Airnya sejuk dan kolamnya terawat. Sering ke sini buat nemenin anak latihan renang sekolah. Lokasi gampang banget dicari pinggir jalan Gatot Subroto, parkiran luas."
            </p>
            <div class="home-testimonial-author">
              <div class="home-testimonial-avatar">BS</div>
              <div class="home-testimonial-info">
                <strong class="home-testimonial-name">Bambang S.</strong>
                <span class="home-testimonial-role">Warga Cilacap • Google Review</span>
              </div>
            </div>
          </article>

          <article class="home-testimonial-card">
            <div class="home-testimonial-stars" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
            <p class="home-testimonial-quote">
              "Kemarin ada acara hajatan keluarga di Sentul Hall. Gedungnya megah gaya pilar klasik, ruangannya adem dan area parkir mobilnya luas banget."
            </p>
            <div class="home-testimonial-author">
              <div class="home-testimonial-avatar">DA</div>
              <div class="home-testimonial-info">
                <strong class="home-testimonial-name">Dimas A.</strong>
                <span class="home-testimonial-role">Tamu Acara Sentul Hall • Google Review</span>
              </div>
            </div>
          </article>
        </div>

        <div class="home-testimonial-footer">
          <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>" target="_blank" rel="noopener noreferrer" class="home-testimonial-link">
            Lihat Semua Ulasan di Google Maps ↗
          </a>
        </div>
      </div>
    </section>

    <!-- CALL TO ACTION (CTA) SECTION -->
    <section class="home-cta-banner">
      <div class="container">
        <div class="home-cta-content">
          <h2 class="home-cta-title">Siap Menikmati Kesegaran Hari Ini?</h2>
          <p class="home-cta-desc">Kunjungi kami di <?= htmlspecialchars($pengaturan['alamat']); ?>. Rencanakan liburan seru Anda dan keluarga sekarang juga!</p>
          <div class="home-hero-actions" style="justify-content: center;">
            <a href="pesan_tiket.php" class="btn btn-primary">Pesan Tiket Sekarang</a>
            <button type="button" id="btn-info-tiket" class="btn btn-secondary">Cek Jam Buka &amp; Tiket</button>
          </div>
        </div>
      </div>
    </section>

    <!-- MODAL POP-UP INFO TIKET & JAM OPERASIONAL -->
    <dialog id="modal-info-tiket" class="home-modal">
      <div class="home-modal-content">
        <div class="home-modal-header">
          <h3 class="home-modal-title">🎫 Informasi Tiket &amp; Jam Buka</h3>
          <button type="button" id="btn-close-modal" class="home-modal-close" aria-label="Tutup Modal">&times;</button>
        </div>

        <div class="home-modal-body">
          <p>Selamat datang di <strong>Tirta Sentul Waterpark &amp; Hall Cilacap</strong>! Berikut rincian tarif masuk dan waktu operasional kami:</p>

          <div class="home-modal-price-box">
            <div class="home-modal-price-item">
              <span>Senin – Jumat (Weekday)</span>
              <span>
                <?php if ($tiket_weekday): ?>
                  Rp <?= number_format($tiket_weekday['harga'], 0, ',', '.'); ?> / <?= htmlspecialchars($tiket_weekday['satuan']); ?>
                <?php else: ?>
                  Tidak tersedia
                <?php endif; ?>
              </span>
            </div>
            <div class="home-modal-price-item">
              <span>Sabtu – Minggu &amp; Libur Nasional</span>
              <span>
                <?php if ($tiket_weekend): ?>
                  Rp <?= number_format($tiket_weekend['harga'], 0, ',', '.'); ?> / <?= htmlspecialchars($tiket_weekend['satuan']); ?>
                <?php else: ?>
                  Tidak tersedia
                <?php endif; ?>
              </span>
            </div>
            <div class="home-modal-price-item">
              <span>Rombongan Sekolah / Instansi</span>
              <span>Hubungi WA</span>
            </div>
            <div class="home-modal-price-item">
              <span>Jam Operasional</span>
              <span><?= htmlspecialchars($pengaturan['jadwal_operasional']); ?></span>
            </div>
          </div>

          <p class="home-modal-note">📍 <em><?= htmlspecialchars($pengaturan['alamat']); ?></em></p>
        </div>

        <div class="home-modal-actions">
          <a href="pesan_tiket.php" class="btn btn-primary">Pesan Tiket</a>
          <a href="<?= htmlspecialchars($link_wa); ?>?text=Halo%20Tirta%20Sentul,%20saya%20ingin%20tanya%20info%20tiket%20dan%20booking%20rombongan%20sekolah"
             target="_blank"
             rel="noopener noreferrer"
             class="btn btn-secondary">
            💬 Hubungi WhatsApp
          </a>
          <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>"
             target="_blank"
             rel="noopener noreferrer"
             class="btn btn-secondary">
            📍 Google Maps
          </a>
        </div>
      </div>
    </dialog>
  </main>

<?php include 'includes/footer.php'; ?>
