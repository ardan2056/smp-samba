<?php
/**
 * CMS Analytics: Statistik & Indikator Klik Navigasi Header Web Utama
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

// Handle Reset Action via POST or GET fallback
if (($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset') || (isset($_GET['action']) && $_GET['action'] === 'reset')) {
    try {
        $pdo->exec("UPDATE nav_clicks SET click_count = 0, last_clicked_at = NULL");
        $pdo->exec("TRUNCATE TABLE nav_click_logs");

        logActivity($_SESSION['admin_username'] ?? 'admin', 'Reset Statistik Klik Header', 'Analytics', 'Success');
        setFlash('success', 'Seluruh data statistik klik navigasi header berhasil direset menjadi 0.');
    } catch (Exception $e) {
        setFlash('danger', 'Gagal mereset data: ' . $e->getMessage());
    }
    header('Location: ' . BASE_URL . '/admin/analytics/index.php');
    exit;
}

$pageTitle = 'Statistik & Indikator Klik Header';
$activeMenu = 'analytics';

require_once __DIR__ . '/../includes/admin_header.php';

// Fetch Header Navigation Click Summary
$navClicksStmt = $pdo->query("SELECT * FROM nav_clicks ORDER BY click_count DESC, id ASC");
$navClicks = $navClicksStmt->fetchAll();

$totalClicks = 0;
foreach ($navClicks as $item) {
    $totalClicks += (int) $item['click_count'];
}

$topSection = !empty($navClicks) && $navClicks[0]['click_count'] > 0 ? $navClicks[0] : null;
?>

<!-- ==========================================
     BAGIAN A: PERINGKAT SECTION PALING SERING DIKLIK
     ========================================== -->
<div class="admin-card" style="margin-bottom: 28px;">
  <div class="card-header" style="flex-wrap:wrap; gap:16px;">
    <div class="card-title-group">
      <div class="card-section-icon-badge" style="background:#e0f2fe; color:#0284c7;">
        <i class="bi bi-pie-chart-fill"></i>
      </div>
      <div class="card-title-meta">
        <h2 style="font-size:1.15rem; font-weight:700; color:var(--admin-text); margin:0;">Indikator Intensitas Klik Section Navigasi</h2>
        <p style="font-size:0.82rem; color:var(--admin-text-muted); margin:2px 0 0 0;">
          Memantau bagian menu header web utama yang paling diminati &amp; paling sering dipencet oleh pengunjung website
        </p>
      </div>
    </div>

    <div style="display:flex; align-items:center; gap:12px;">
      <!-- Form Reset Statistik Langsung -->
      <form method="POST" action="<?= BASE_URL ?>/admin/analytics/reset.php" onsubmit="return confirm('Apakah Anda yakin ingin mereset seluruh data statistik klik navigasi header? Semua hitungan klik akan dikosongkan.');" style="margin:0;">
        <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">
          <i class="bi bi-arrow-counterclockwise"></i> Reset Statistik
        </button>
      </form>
    </div>
  </div>

  <div class="card-body">
    <div style="display:flex; flex-direction:column; gap:16px;">
      <?php if (!empty($navClicks)): ?>
        <?php
        $rank = 0;
        $barColors = [
          'linear-gradient(90deg, #10b981 0%, #059669 100%)', // Emerald Green
          'linear-gradient(90deg, #3b82f6 0%, #2563eb 100%)', // Blue
          'linear-gradient(90deg, #f59e0b 0%, #d97706 100%)', // Amber
          'linear-gradient(90deg, #8b5cf6 0%, #7c3aed 100%)', // Purple
          'linear-gradient(90deg, #06b6d4 0%, #0891b2 100%)', // Cyan
          'linear-gradient(90deg, #ec4899 0%, #db2777 100%)', // Pink
          'linear-gradient(90deg, #64748b 0%, #475569 100%)', // Slate
          'linear-gradient(90deg, #94a3b8 0%, #64748b 100%)', // Light Slate
        ];
        ?>
        <?php foreach ($navClicks as $item): ?>
          <?php
          $rank++;
          $count = (int) $item['click_count'];
          $pct = $totalClicks > 0 ? round(($count / $totalClicks) * 100, 1) : 0;
          $color = $barColors[($rank - 1) % count($barColors)];

          // Badge Styling
          if ($rank === 1 && $count > 0) {
            $badgeLabel = '<span class="badge" style="background:#FEF08A; color:#854D0E; font-weight:700; border:1px solid #FDE047;"><i class="bi bi-trophy-fill"></i> #1 Terfavorit</span>';
          } elseif ($rank === 2 && $count > 0) {
            $badgeLabel = '<span class="badge" style="background:#E2E8F0; color:#334155; font-weight:700; border:1px solid #CBD5E1;"><i class="bi bi-award-fill"></i> #2 Populer</span>';
          } elseif ($rank === 3 && $count > 0) {
            $badgeLabel = '<span class="badge" style="background:#FFEDD5; color:#9A3412; font-weight:700; border:1px solid #FDBA74;"><i class="bi bi-star-fill"></i> #3 Populer</span>';
          } else {
            $badgeLabel = '<span class="badge badge-info">Rank #' . $rank . '</span>';
          }
          ?>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; transition:transform 0.2s, box-shadow 0.2s;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
              <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:36px; height:36px; border-radius:10px; background:#ffffff; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:var(--admin-primary); font-size:1.1rem; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                  <i class="bi <?= htmlspecialchars($item['nav_icon'] ?? 'bi-link-45deg') ?>"></i>
                </div>
                <div>
                  <div style="display:flex; align-items:center; gap:8px;">
                    <strong style="font-size:0.98rem; color:var(--admin-text);"><?= htmlspecialchars($item['section_title']) ?></strong>
                    <code style="font-size:0.75rem; color:var(--admin-primary); background:rgba(45,106,79,0.08); padding:2px 6px; border-radius:4px;">#<?= htmlspecialchars($item['section_id']) ?></code>
                    <?= $badgeLabel ?>
                  </div>
                  <div style="font-size:0.78rem; color:var(--admin-text-muted); margin-top:2px;">
                    Terakhir diklik: <?= !empty($item['last_clicked_at']) ? date('d M Y, H:i', strtotime($item['last_clicked_at'])) : 'Belum ada klik' ?>
                  </div>
                </div>
              </div>

              <div style="text-align:right;">
                <div style="font-size:1.15rem; font-weight:700; color:var(--admin-text);">
                  <?= number_format($count) ?> <span style="font-size:0.8rem; font-weight:500; color:var(--admin-text-muted);">klik</span>
                </div>
                <div style="font-size:0.82rem; font-weight:600; color:var(--admin-primary);">
                  <?= $pct ?>% dari total
                </div>
              </div>
            </div>

            <!-- Progress Bar -->
            <div style="height:10px; width:100%; background:#e2e8f0; border-radius:999px; overflow:hidden; position:relative;">
              <div style="height:100%; width:<?= $pct ?>%; background:<?= $color ?>; border-radius:999px; transition:width 0.8s cubic-bezier(0.4, 0, 0.2, 1);"></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="text-align:center; padding:32px; color:var(--admin-muted);">
          Belum ada data klik navigasi header yang tercatat.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>