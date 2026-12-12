<?php
/**
 * Public Footer Component
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$settings = getSettings();
?>
<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-logo-wide-wrap">
          <img
            src="<?= file_exists(BASE_DIR . '/assets/images/logo-samba-white.png') ? BASE_URL . '/assets/images/logo-samba-white.png' : getLogoUrl($settings) ?>"
            alt="<?= htmlspecialchars($settings['school_name']) ?>" class="footer-logo-wide-img">
        </div>
        <div class="footer-network-logo-wrap">
          <img src="<?= BASE_URL ?>/assets/images/logo-jsan-white.png" alt="Logo Jaringan Sekolah Alam Nusantara"
            class="footer-network-logo-img">
        </div>
        <div class="guru-socials footer-socials" style="justify-content: flex-start;">
          <?php if (!empty($settings['instagram'])): ?>
            <a href="<?= htmlspecialchars($settings['instagram']) ?>" class="social-icon" target="_blank"
              title="Instagram"><i class="bi bi-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty($settings['facebook'])): ?>
            <a href="<?= htmlspecialchars($settings['facebook']) ?>" class="social-icon" target="_blank"
              title="Facebook"><i class="bi bi-facebook"></i></a>
          <?php endif; ?>
          <?php if (!empty($settings['youtube'])): ?>
            <a href="<?= htmlspecialchars($settings['youtube']) ?>" class="social-icon" target="_blank" title="YouTube"><i
                class="bi bi-youtube"></i></a>
          <?php endif; ?>
        </div>
      </div>

      <div class="footer-col">
        <h5>Tautan Cepat</h5>
        <div class="footer-links">
          <a href="#tentang">Tentang Kami</a>
          <a href="#program">Program Unggulan</a>
          <a href="#galeri">Galeri Kegiatan</a>
          <a href="#testimoni">Testimoni</a>
        </div>
      </div>

      <div class="footer-col">
        <h5>Informasi</h5>
        <div class="footer-links">
          <a href="#faq">Pertanyaan (FAQ)</a>
          <a href="#kontak">Kontak Kami</a>
          <a href="<?= BASE_URL ?>/admin/login.php" target="_blank">Login Admin CMS</a>
        </div>
      </div>

      <div class="footer-col">
        <h5>Kontak</h5>
        <p style="font-size:0.9rem; margin-bottom:10px;"><i class="bi bi-geo-alt-fill"
            style="color:var(--primary-light);"></i> <?= htmlspecialchars($settings['address']) ?></p>
        <p style="font-size:0.9rem; margin-bottom:10px;"><i class="bi bi-telephone-fill"
            style="color:var(--primary-light);"></i> <?= htmlspecialchars($settings['phone']) ?></p>
        <p style="font-size:0.9rem;"><i class="bi bi-envelope-fill" style="color:var(--primary-light);"></i>
          <?= htmlspecialchars($settings['email']) ?>
        </p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>2026 | Sekolah Alam Balikpapan | Insos Bionic | Institut Teknologi Kalimantan</p>
    </div>
  </div>
</footer>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightboxModal">
  <div class="lightbox-content">
    <button class="lightbox-close" aria-label="Close Lightbox">&times;</button>
    <img src="" id="lightboxImg" alt="Galeri Preview">
    <div class="lightbox-caption" id="lightboxCaption"></div>
  </div>
</div>

<!-- Main Public JS -->
<script
  src="<?= BASE_URL ?>/assets/js/main.js?v=<?= file_exists(BASE_DIR . '/assets/js/main.js') ? filemtime(BASE_DIR . '/assets/js/main.js') : time() ?>"></script>
</body>

</html>