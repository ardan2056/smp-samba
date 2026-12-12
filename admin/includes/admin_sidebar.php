<?php
/**
 * Admin Sidebar Navigation Component
 * SMP Sekolah Alam CMS (Modern Institutional Layout Structure)
 */

$activeMenu = $activeMenu ?? 'dashboard';
$settings = $settings ?? getSettings();
?>
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo-wide-wrap">
      <img src="<?= getLogoUrl($settings) ?>" alt="Logo" class="sidebar-logo-wide-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
      <span class="sidebar-brand-fallback" style="display:none; font-weight:700; color:var(--admin-dark);"><?= htmlspecialchars($settings['school_name'] ?? 'Sekolah Alam') ?></span>
    </div>

    <!-- Sidebar Collapse Toggle Arrow Button -->
    <button id="sidebarToggleBtn" class="sidebar-toggle-btn" aria-label="Toggle Sidebar" title="Ciutkan / Perluas Sidebar">
      <i class="bi bi-chevron-left"></i>
    </button>
  </div>

  <nav class="sidebar-nav">
    
    <!-- Section: UTAMA -->
    <div>
      <div class="sidebar-section-title">UTAMA</div>
      <a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-item-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> <span class="nav-text">Dashboard</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/analytics/index.php" class="nav-item-link <?= $activeMenu === 'analytics' ? 'active' : '' ?>">
        <i class="bi bi-bar-chart-line-fill"></i> <span class="nav-text">Statistik Klik Header</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/monitoring/index.php" class="nav-item-link <?= $activeMenu === 'monitoring' ? 'active' : '' ?>">
        <i class="bi bi-shield-check"></i> <span class="nav-text">Monitoring System</span>
      </a>
    </div>

    <!-- Section: MANAJEMEN KONTEN -->
    <div>
      <div class="sidebar-section-title">MANAJEMEN KONTEN</div>

      <a href="<?= BASE_URL ?>/admin/hero/index.php" class="nav-item-link <?= $activeMenu === 'hero' ? 'active' : '' ?>">
        <i class="bi bi-card-heading"></i> <span class="nav-text">Hero Banner</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/tentang/index.php" class="nav-item-link <?= $activeMenu === 'tentang' ? 'active' : '' ?>">
        <i class="bi bi-info-circle"></i> <span class="nav-text">Tentang Sekolah</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/program/index.php" class="nav-item-link <?= $activeMenu === 'program' ? 'active' : '' ?>">
        <i class="bi bi-book"></i> <span class="nav-text">Program Unggulan</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/galeri/index.php" class="nav-item-link <?= $activeMenu === 'galeri' ? 'active' : '' ?>">
        <i class="bi bi-images"></i> <span class="nav-text">Galeri Foto</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/testimoni/index.php" class="nav-item-link <?= $activeMenu === 'testimoni' ? 'active' : '' ?>">
        <i class="bi bi-chat-quote"></i> <span class="nav-text">Testimoni</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/faq/index.php" class="nav-item-link <?= $activeMenu === 'faq' ? 'active' : '' ?>">
        <i class="bi bi-question-circle"></i> <span class="nav-text">FAQ Accordion</span>
      </a>
    </div>

    <!-- Section: PENGATURAN -->
    <div>
      <div class="sidebar-section-title">PENGATURAN</div>

      <a href="<?= BASE_URL ?>/admin/settings/index.php" class="nav-item-link <?= $activeMenu === 'settings' ? 'active' : '' ?>">
        <i class="bi bi-gear"></i> <span class="nav-text">Pengaturan Web</span>
      </a>

      <a href="<?= BASE_URL ?>/admin/password/index.php" class="nav-item-link <?= $activeMenu === 'password' ? 'active' : '' ?>">
        <i class="bi bi-key"></i> <span class="nav-text">Ganti Password Admin</span>
      </a>
    </div>

    <!-- Sidebar Bottom System Status Widget Card -->
    <div class="sidebar-bottom-widget">
      <div>
        <span class="widget-status-dot"></span>
        <span class="widget-header-title">SISTEM CMS ONLINE</span>
      </div>
      <div class="widget-desc">
        Server terhubung &amp; sistem database siap beroperasi.
      </div>
      <a href="<?= BASE_URL ?>/admin/monitoring/index.php" class="btn-widget-action">
        <i class="bi bi-activity"></i> LIHAT LOGS
      </a>
    </div>

    <div style="margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.08);">
      <a href="<?= BASE_URL ?>/admin/logout.php" class="nav-item-link" style="color: #FF8A80;">
        <i class="bi bi-box-arrow-right"></i> <span class="nav-text">Logout Keluar</span>
      </a>
    </div>
  </nav>
</aside>