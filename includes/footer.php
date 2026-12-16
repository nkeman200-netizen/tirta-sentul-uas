<footer class="footer">
    <div class="container footer-grid">
        <!-- Kolom 1: Identitas & Alamat -->
        <div class="footer-col">
            <h3>Tirta Sentul</h3>
            <p><?= nl2br(htmlspecialchars($pengaturan['alamat'])); ?></p>
        </div>

        <!-- Kolom 2: Jadwal Operasional -->
        <div class="footer-col">
            <h4>Jam Operasional</h4>
            <p><?= htmlspecialchars($pengaturan['jadwal_operasional']); ?></p>
        </div>

        <!-- Kolom 3: Kontak & Lokasi -->
        <div class="footer-col">
            <h4>Informasi & Lokasi</h4>
            <ul class="footer-links">
                <li>
                    <a href="<?= htmlspecialchars($link_wa); ?>" target="_blank" rel="noopener">
                        WhatsApp: <?= htmlspecialchars($pengaturan['no_wa']); ?>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>" target="_blank" rel="noopener">
                        Buka di Google Maps
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y'); ?> Tirta Sentul. Hak Cipta Dilindungi.</p>
        <!-- DILARANG menambahkan link Login Admin di sini -->
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>