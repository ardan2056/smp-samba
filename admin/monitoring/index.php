<?php
/**
 * CMS Monitoring Activity Logs Page
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

// Handle Reset Activity Logs Action
if (($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset_logs') || (isset($_GET['action']) && $_GET['action'] === 'reset_logs')) {
    try {
        $pdo->exec("TRUNCATE TABLE activity_logs");
        logActivity($_SESSION['admin_username'] ?? 'admin', 'Reset Seluruh Log Aktivitas Sistem', 'Monitoring', 'Success');
        setFlash('success', 'Seluruh riwayat log aktivitas sistem berhasil direset.');
    } catch (Exception $e) {
        setFlash('danger', 'Gagal mereset log aktivitas: ' . $e->getMessage());
    }
    header('Location: ' . BASE_URL . '/admin/monitoring/index.php');
    exit;
}

$pageTitle = 'Monitoring Activity Log System';
$activeMenu = 'monitoring';

require_once __DIR__ . '/../includes/admin_header.php';

$perPage = 15;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

$totalItems = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $pdo->prepare("SELECT * FROM activity_logs ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<div class="admin-card">
  <div class="card-header" style="flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
    <div class="card-title-group">
      <div class="card-section-icon-badge" style="background: rgba(45,106,79,0.1); color: var(--admin-primary);">
        <i class="bi bi-shield-check"></i>
      </div>
      <div class="card-title-meta">
        <h2 style="font-size:1.15rem; font-weight:700; color:var(--admin-text); margin:0;">Activity Log System Audit</h2>
        <p style="font-size:0.82rem; color:var(--admin-text-muted); margin:2px 0 0 0;">
          Audit jejak rekam aktivitas dan pengoperasian sistem oleh administrator
        </p>
      </div>
    </div>

    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
      <div class="search-box" style="margin:0;">
        <i class="bi bi-search"></i>
        <input type="text" id="tableSearch" placeholder="Cari log aktivitas...">
      </div>

      <!-- Form Reset Activity Logs -->
      <form method="POST" action="<?= BASE_URL ?>/admin/monitoring/reset.php" onsubmit="return confirm('Apakah Anda yakin ingin mereset seluruh riwayat log aktivitas sistem? Semua catatan log akan dikosongkan.');" style="margin:0;">
        <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">
          <i class="bi bi-arrow-counterclockwise"></i> Reset Logs
        </button>
      </form>
    </div>
  </div>

  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="60">ID</th>
          <th>User</th>
          <th>Aksi</th>
          <th>Modul</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logs)): ?>
          <?php foreach ($logs as $log): ?>
            <?php
              $timestamp = strtotime($log['created_at']);
              $date = date('d M Y', $timestamp);
              $time = date('H:i:s', $timestamp);
            ?>
            <tr>
              <td>#<?= $log['id'] ?></td>
              <td><strong><?= htmlspecialchars($log['user_name']) ?></strong></td>
              <td><?= htmlspecialchars($log['action']) ?></td>
              <td><span class="badge badge-info"><?= htmlspecialchars($log['module']) ?></span></td>
              <td><?= $date ?></td>
              <td><?= $time ?></td>
              <td>
                <span class="badge badge-<?= strtolower($log['status']) === 'success' ? 'success' : 'danger' ?>">
                  <?= htmlspecialchars($log['status']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7" style="text-align:center; color:var(--admin-muted); padding:28px;">Belum ada log aktivitas tercatat.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  
  <?php if ($totalPages > 1): ?>
    <div class="card-body" style="padding-top:0;">
      <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="?page=<?= $i ?>" class="page-item <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
