<?php
/**
 * Public Header / Navigation Component
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= htmlspecialchars($settings['school_name']) ?> -
    <?= htmlspecialchars($settings['tagline']) ?>
  </title>
  <meta name="description"
    content="SMP Sekolah Alam - Sekolah Menengah Pertama Berbasis Alam & Karakter Unggul di Indonesia.">

  <!-- Favicon -->
  <link rel="icon" href="<?= getLogoUrl($settings) ?>">

  <!-- Bootstrap Icons CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Custom Public CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= file_exists(BASE_DIR . '/assets/css/style.css') ? filemtime(BASE_DIR . '/assets/css/style.css') : time() ?>">
</head>

<body>

  <!-- Preloader Animasi 2 Detik -->
  <?php include __DIR__ . '/preloader.php'; ?>

  <!-- Pop-up Modal Informasi / Poster Maklumat Pelayanan -->
  <?php include __DIR__ . '/popup_modal.php'; ?>

  <!-- Sticky Navbar -->
  <nav class="navbar">
    <div class="container navbar-container">
      <a href="<?= BASE_URL ?>/index.php" class="nav-brand"
        aria-label="<?= htmlspecialchars($settings['school_name']) ?>">
        <div class="nav-logo-wide">
          <img src="<?= getLogoUrl($settings) ?>" alt="<?= htmlspecialchars($settings['school_name']) ?>"
            class="nav-logo-wide-img"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
          <span class="nav-logo-fallback-text"
            style="display:none; font-weight:700; color:var(--dark); font-size:1.2rem;">
            <?= htmlspecialchars($settings['school_name']) ?>
          </span>
        </div>
      </a>

      <!-- Dark backdrop for mobile menu -->
      <div class="nav-backdrop" id="navBackdrop"></div>

      <ul class="nav-menu" id="navMenu">
        <li><a href="#tentang" class="nav-link">Tentang</a></li>
        <li><a href="#program" class="nav-link">Program</a></li>
        <li><a href="#galeri" class="nav-link">Galeri</a></li>
        <li><a href="#testimoni" class="nav-link">Testimoni</a></li>
        <li><a href="#faq" class="nav-link">FAQ</a></li>
        <li><a href="#kontak" class="nav-link">Kontak</a></li>
      </ul>

      <div class="nav-actions">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn btn-primary btn-admin">ADMIN</a>
        <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Toggle Menu">
          <i class="bi bi-list"></i>
        </button>
      </div>
    </div>
  </nav>