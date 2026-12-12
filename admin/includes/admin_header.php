<?php
/**
 * Admin Layout Header Component
 * SMP Sekolah Alam CMS (Modern Institutional Layout)
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdminLogin();

$pageTitle = $pageTitle ?? 'Dashboard CMS';
$flash = getFlash();

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> - <?= htmlspecialchars($settings['school_name'] ?? 'SMP Sekolah Alam') ?> CMS</title>
  
  <!-- Favicon -->
  <link rel="icon" href="<?= getLogoUrl($settings) ?>">

  <!-- Bootstrap Icons CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Custom Admin CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= file_exists(BASE_DIR . '/assets/css/admin.css') ? filemtime(BASE_DIR . '/assets/css/admin.css') : time() ?>">
</head>
<body>

  <?php require_once __DIR__ . '/admin_sidebar.php'; ?>

  <div class="admin-main">
    <!-- Header Navbar -->
    <header class="admin-header">
      <div style="display:flex; align-items:center; gap:16px;">
        <button id="sidebarToggle" class="btn-admin btn-admin-secondary btn-admin-sm" style="display:none;" aria-label="Toggle Mobile Menu">
          <i class="bi bi-list" style="font-size:1.2rem;"></i>
        </button>
        <h2 class="header-title"><?= htmlspecialchars($pageTitle) ?></h2>
      </div>

      <div style="display:flex; align-items:center; gap:16px;">
        <!-- User Profile Avatar Card -->
        <div class="user-profile">
          <div style="text-align:right;">
            <div style="font-weight:700; font-size:0.88rem; color:var(--admin-text);"><?= htmlspecialchars($_SESSION['admin_fullname'] ?? 'Administrator') ?></div>
            <div style="font-size:0.75rem; color:var(--admin-text-muted);"><?= ucfirst(htmlspecialchars($_SESSION['admin_role'] ?? 'admin')) ?></div>
          </div>
          <div style="position:relative;">
            <div class="user-avatar">
              <?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?>
            </div>
            <span style="position:absolute; bottom:0; right:0; width:10px; height:10px; border-radius:50%; background:#10B981; border:2px solid #ffffff;" title="Online"></span>
          </div>
        </div>
      </div>
    </header>

    <div class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>" style="margin-bottom: 24px;">
          <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
          <div><?= htmlspecialchars($flash['message']) ?></div>
        </div>
      <?php endif; ?>
