  <footer class="site-footer">
    <div class="container footer-grid">
      
      <div class="footer-col">
        <h3>Tirta Sentul Cilacap</h3>
        <p>Destinasi rekreasi air dan arena olahraga semi-indoor di Cilacap. Berenang nyaman, sejuk tanpa terik matahari langsung.</p>
      </div>

      <div class="footer-col">
        <h4>Navigasi</h4>
        <ul class="footer-links">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="tentang.php">Tentang Kami</a></li>
          <li><a href="fasilitas.php">Fasilitas</a></li>
          <li><a href="pesan_tiket.php">Pesan Tiket</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Jam Operasional</h4>
        <p><?= htmlspecialchars($pengaturan['jadwal_operasional']); ?></p>
      </div>

      <div class="footer-col">
        <h4>Kontak &amp; Lokasi</h4>
        <div class="footer-contact-item">
          <span>📍 <?= nl2br(htmlspecialchars($pengaturan['alamat'])); ?></span>
        </div>
        <ul class="footer-links">
          <li>
            <a href="<?= htmlspecialchars($link_wa, ); ?>" target="_blank" rel="noopener noreferrer">
              📞 WhatsApp: <?= htmlspecialchars($pengaturan['no_wa']); ?>
            </a>
          </li>
          <li>
            <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>" target="_blank" rel="noopener noreferrer">
              🗺️ Buka di Google Maps
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>&copy; <?= date('Y'); ?> Tirta Sentul Waterpark &amp; Hall Cilacap.</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>