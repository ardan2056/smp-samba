<?php
/**
 * Info Popup Modal Component (Maklumat Pelayanan / Poster Informasi)
 * SMP Sekolah Alam / ITK
 * 
 * Muncul otomatis setelah preloader selesai dimuat.
 * Dilengkapi tombol close (X) dan keyboard Escape handling untuk lanjut eksplorasi.
 */

if (!isset($settings)) {
    $settings = getSettings();
}

// Cek apakah pop-up diaktifkan pada pengaturan
$popupEnabled = isset($settings['popup_enabled']) ? (int)$settings['popup_enabled'] : 1;
if (!$popupEnabled) {
    return;
}

$popupImageUrl = getPopupImageUrl($settings);
if (empty($popupImageUrl)) {
    return;
}
$popupTitle = !empty($settings['popup_title']) ? $settings['popup_title'] : 'Maklumat Pelayanan';
?>

<!-- ==========================================================================
     POP-UP MODAL INFORMASI / MAKLUMAT PELAYANAN
     ========================================================================== -->
<div 
  id="infoPopupModal" 
  class="info-popup-modal" 
  role="dialog" 
  aria-modal="true" 
  aria-labelledby="infoPopupTitle" 
  aria-hidden="true"
  data-popup-enabled="1"
>
  <!-- Frosted Glass Blur Backdrop -->
  <div class="info-popup-backdrop" id="infoPopupBackdrop" tabindex="-1"></div>

  <!-- Popup Dialog Box -->
  <div class="info-popup-dialog">
    <!-- Floating Close Button (X) at Top-Right Corner -->
    <button 
      type="button" 
      class="info-popup-close" 
      id="infoPopupClose" 
      aria-label="Tutup Informasi & Lanjut Eksplorasi"
      title="Tutup & Jelajahi Website"
    >
      <i class="bi bi-x-lg"></i>
    </button>

    <!-- Poster Content Container -->
    <div class="info-popup-content">
      <div class="info-popup-image-wrapper">
        <img 
          src="<?= $popupImageUrl ?>" 
          alt="<?= htmlspecialchars($popupTitle) ?>" 
          id="infoPopupTitle"
          class="info-popup-img"
          loading="eager"
        >
      </div>
    </div>
  </div>
</div>
