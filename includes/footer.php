  <!-- FOOTER BERSAMA -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <!-- Kolom 1: Profil Singkat -->
      <div class="footer-col">
        <h3>Tirta Sentul Cilacap</h3>
        <p>Destinasi rekreasi air dan arena olahraga semi-indoor di Cilacap. Berenang nyaman, sejuk tanpa terik matahari langsung.</p>
      </div>

      <!-- Kolom 2: Navigasi -->
      <div class="footer-col">
        <h4>Navigasi</h4>
        <ul class="footer-links">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="tentang.php">Tentang Kami</a></li>
          <li><a href="fasilitas.php">Fasilitas</a></li>
          <li><a href="pesan_tiket.php">Pesan Tiket</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Jadwal Operasional -->
      <div class="footer-col">
        <h4>Jam Operasional</h4>
        <ul class="footer-links">
          <li><?= htmlspecialchars($pengaturan['jadwal_operasional'], ENT_QUOTES, 'UTF-8'); ?></li>
        </ul>
      </div>

      <!-- Kolom 4: Kontak & Lokasi -->
      <div class="footer-col">
        <h4>Kontak &amp; Lokasi</h4>
        <div class="footer-contact-item">
          <span>📍 <?= nl2br(htmlspecialchars($pengaturan['alamat'], ENT_QUOTES, 'UTF-8')); ?></span>
        </div>
        <ul class="footer-links">
          <li>
            <a href="<?= htmlspecialchars($link_wa, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
              📞 WhatsApp: <?= htmlspecialchars($pengaturan['no_wa'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
          </li>
          <li>
            <a href="<?= htmlspecialchars($pengaturan['link_maps'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
              🗺️ Buka di Google Maps
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>&copy; <?= date('Y'); ?> Tirta Sentul Waterpark &amp; Hall Cilacap.</p>
      <!-- DILARANG menambahkan link Login Admin/Petugas di sini -->
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>