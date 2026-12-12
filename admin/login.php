<?php
/**
 * Admin Login Page
 * SMP Sekolah Alam CMS
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
  header('Location: ' . BASE_URL . '/admin/dashboard.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = sanitizeInput($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if (empty($username) || empty($password)) {
    $error = 'Username dan password wajib diisi!';
  } else {
    if (loginAdmin($username, $password)) {
      header('Location: ' . BASE_URL . '/admin/dashboard.php');
      exit;
    } else {
      $error = 'Username atau password salah! Silakan coba lagi.';
    }
  }
}
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - <?= htmlspecialchars($settings['school_name'] ?? 'SMP Sekolah Alam') ?> CMS</title>

  <!-- Favicon -->
  <link rel="icon" href="<?= getLogoUrl($settings) ?>">

  <!-- Bootstrap Icons CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Custom Admin CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css?v=<?= file_exists(BASE_DIR . '/assets/css/admin.css') ? filemtime(BASE_DIR . '/assets/css/admin.css') : time() ?>">
</head>

<body class="login-body">

  <div class="login-card">
    <div class="login-header">
      <div class="login-logo-wide">
        <img src="<?= getLogoUrl($settings) ?>" alt="Logo" class="login-logo-wide-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
        <i class="bi bi-tree-fill" style="display:none; font-size:2rem; color:var(--admin-primary);"></i>
      </div>
      <p style="font-size:0.95rem; font-weight:600; color:var(--admin-muted); margin-top:12px; letter-spacing:0.5px;">CMS ADMIN PANEL</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"
        style="padding:12px 16px; font-size:0.875rem; border-radius:8px; margin-bottom:20px; background:#FFEBEE; color:#C62828; border:1px solid #FFCDD2; display:flex; align-items:center; gap:10px;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <form action="" method="POST">
      <div style="margin-bottom: 20px;">
        <label for="username"
          style="display:block; font-weight:600; font-size:0.875rem; margin-bottom:8px;">Username</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username admin..."
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required
          style="width:100%; padding:12px 16px; border-radius:8px; border:1.5px solid var(--admin-border);">
      </div>

      <div style="margin-bottom: 24px;">
        <label for="password"
          style="display:block; font-weight:600; font-size:0.875rem; margin-bottom:8px;">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password..."
          required style="width:100%; padding:12px 16px; border-radius:8px; border:1.5px solid var(--admin-border);">
      </div>

      <button type="submit" class="btn-admin btn-admin-primary"
        style="width:100%; justify-content:center; padding:14px;">
        <i class="bi bi-box-arrow-in-right"></i> Masuk Ke Dashboard
      </button>
    </form>

    <div style="text-align:center; margin-top:24px; font-size:0.85rem; color:var(--admin-muted);">
      <a href="<?= BASE_URL ?>/index.php" style="color:var(--admin-primary); text-decoration:none; font-weight:500;">
        &larr; Kembali ke Website Utama
      </a>
    </div>
  </div>

</body>

</html>