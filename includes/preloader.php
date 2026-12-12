<?php
/**
 * Preloader Component - SMP Sekolah Alam
 * Durasi Animasi: 2 Detik
 * 
 * Silakan ganti logo pada tag <img> di bawah ini sesuai kebutuhan Anda.
 */
?>
<!-- ==========================================================================
     PRELOADER COMPONENT (2 DETIK ANIMASI LOGO)
     ========================================================================== -->
<div id="preloader" class="preloader" aria-hidden="false" role="status" aria-label="Memuat Halaman">
  <div class="preloader-backdrop"></div>
  
  <div class="preloader-content">
    <!-- Efek Cahaya Radial & Denyut Gelombang (Pulse Rings) -->
    <div class="preloader-ambient-glow"></div>
    <div class="preloader-pulse-ring ring-1"></div>
    <div class="preloader-pulse-ring ring-2"></div>
    <div class="preloader-pulse-ring ring-3"></div>

    <!-- Container Logo dengan Efek Floating & Shimmer -->
    <div class="preloader-logo-container">
      <!-- Logo Terhubung Dinamis ke Pengaturan CMS Dashboard -->
      <img 
        src="<?= getLogoUrl($settings) ?>" 
        alt="<?= htmlspecialchars($settings['school_name'] ?? 'SMP Sekolah Alam') ?>" 
        id="preloaderLogo" 
        class="preloader-logo-img"
        onerror="this.style.display='none'; document.getElementById('preloaderLogoFallback').style.display='flex';"
      >

      <!-- Fallback icon jika file logo belum tersedia atau error -->
      <div id="preloaderLogoFallback" class="preloader-logo-fallback" style="display: none;">
        <i class="bi bi-tree-fill"></i>
      </div>
    </div>

    <!-- Tagline (Opsional) -->
    <?php if (!empty($settings['tagline'])): ?>
      <div class="preloader-brand">
        <span class="preloader-tagline"><?= htmlspecialchars($settings['tagline']) ?></span>
      </div>
    <?php endif; ?>

    <!-- Modern Progress Bar (Durasi 2 Detik) -->
    <div class="preloader-progress-track">
      <div class="preloader-progress-bar" id="preloaderProgressBar"></div>
    </div>

    <!-- Status Mini -->
    <div class="preloader-status-text">
      <span class="preloader-dot"></span>
      <span class="preloader-dot"></span>
      <span class="preloader-dot"></span>
    </div>
  </div>
</div>
<script>
  // Mengunci scroll seketika saat preloader dimuat
  if (document.body) {
    document.body.classList.add('preloader-active');
  }
</script>
