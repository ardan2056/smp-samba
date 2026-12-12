<?php
/**
 * Admin Dashboard Main Overview
 * SMP Sekolah Alam CMS (Modern Institutional Layout)
 */

$pageTitle = 'Dashboard Overview';
$activeMenu = 'dashboard';

require_once __DIR__ . '/includes/admin_header.php';

$pdo = getDBConnection();

// Fetch Count Statistics
$countProgram = $pdo->query("SELECT COUNT(*) FROM program")->fetchColumn();
$countGaleri = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$countTestimoni = $pdo->query("SELECT COUNT(*) FROM testimoni")->fetchColumn();
$countFaq = $pdo->query("SELECT COUNT(*) FROM faq")->fetchColumn();
$countLogs = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();

// Fetch Recent Activity Logs
$logsStmt = $pdo->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 6");
$recentLogs = $logsStmt->fetchAll();
?>

<!-- ==========================================
     BAGIAN A: RINGKASAN STATISTIK CMS
     ========================================== -->
<div class="admin-card">
  <div class="card-header">
    <div class="card-title-group">
      <div class="card-section-icon-badge">
        <i class="bi bi-pie-chart-fill"></i>
      </div>
      <div class="card-title-meta">
        <h2 style="font-size:1.15rem; font-weight:700; color:var(--admin-text); margin:0;">Ringkasan Statistik &amp; Konten CMS</h2>
      </div>
    </div>
  </div>

  <div class="card-body">
    <div class="stats-grid" style="margin-bottom:0; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
      <div class="stat-card">
        <div class="stat-info">
          <h3><?= number_format($countProgram) ?></h3>
          <p>Program Unggulan</p>
        </div>
        <div class="stat-icon green"><i class="bi bi-book"></i></div>
      </div>

      <div class="stat-card">
        <div class="stat-info">
          <h3><?= number_format($countGaleri) ?></h3>
          <p>Foto Galeri</p>
        </div>
        <div class="stat-icon orange"><i class="bi bi-images"></i></div>
      </div>

      <div class="stat-card">
        <div class="stat-info">
          <h3><?= number_format($countTestimoni) ?></h3>
          <p>Testimoni</p>
        </div>
        <div class="stat-icon purple"><i class="bi bi-chat-quote"></i></div>
      </div>

      <div class="stat-card">
        <div class="stat-info">
          <h3><?= number_format($countFaq) ?></h3>
          <p>Pertanyaan FAQ</p>
        </div>
        <div class="stat-icon teal"><i class="bi bi-question-circle"></i></div>
      </div>

      <div class="stat-card">
        <div class="stat-info">
          <h3><?= number_format($countLogs) ?></h3>
          <p>Log Aktivitas</p>
        </div>
        <div class="stat-icon blue"><i class="bi bi-shield-check"></i></div>
      </div>
    </div>
  </div>
</div>

<?php
// Fetch Header Navigation Click Statistics
$navClicksStmt = $pdo->query("SELECT * FROM nav_clicks ORDER BY click_count DESC, id ASC");
$navClicks = $navClicksStmt->fetchAll();

$totalNavClicks = 0;
foreach ($navClicks as $nc) {
    $totalNavClicks += (int)$nc['click_count'];
}
$topNavSection = !empty($navClicks) && $navClicks[0]['click_count'] > 0 ? $navClicks[0] : null;
?>

<!-- ==========================================
     BAGIAN B: INDIKATOR KLIK SECTION HEADER WEB
     ========================================== -->
<div class="admin-card" style="margin-top: 24px;">
  <div class="card-header" style="flex-wrap: wrap; gap: 12px;">
    <div class="card-title-group">
      <div class="card-section-icon-badge" style="background:#e0f2fe; color:#0284c7;">
        <i class="bi bi-cursor-fill"></i>
      </div>
      <div class="card-title-meta">
        <h2 style="font-size:1.15rem; font-weight:700; color:var(--admin-text); margin:0;">Indikator Section Paling Sering Diklik (Header Web Utama)</h2>
        <p style="font-size:0.82rem; color:var(--admin-text-muted); margin:2px 0 0 0;">
          Pantauan langsung section menu navigasi header yang paling sering dipencet pengunjung website
        </p>
      </div>
    </div>
    <div style="display:flex; align-items:center; gap:10px;">
      <a href="<?= BASE_URL ?>/admin/analytics/index.php" class="btn-admin btn-admin-primary btn-admin-sm">
        <i class="bi bi-bar-chart-line-fill"></i> Lihat Detail Statistik
      </a>
    </div>
  </div>

  <div class="card-body">
    <?php if ($topNavSection): ?>
      <div style="background: linear-gradient(135deg, rgba(45,106,79,0.08) 0%, rgba(16,185,129,0.05) 100%); border: 1px solid rgba(45,106,79,0.18); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 38px; height: 38px; border-radius: 50%; background: #FEF08A; color: #854D0E; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
            <i class="bi bi-trophy-fill"></i>
          </div>
          <div>
            <div style="font-size: 0.85rem; font-weight: 700; color: var(--admin-primary);">SECTION PALING POPULER SAAT INI</div>
            <div style="font-size: 0.95rem; font-weight: 600; color: var(--admin-text);">
              Pengunjung paling sering mengklik menu <strong><?= htmlspecialchars($topNavSection['section_title']) ?></strong> (<code>#<?= htmlspecialchars($topNavSection['section_id']) ?></code>)
            </div>
          </div>
        </div>
        <div style="display: flex; align-items: center; gap: 16px;">
          <div style="text-align: right;">
            <div style="font-size: 1.15rem; font-weight: 700; color: var(--admin-primary);"><?= number_format($topNavSection['click_count']) ?> Klik</div>
            <div style="font-size: 0.78rem; color: var(--admin-text-muted);">
              <?= $totalNavClicks > 0 ? round(($topNavSection['click_count'] / $totalNavClicks) * 100, 1) : 0 ?>% dari total <?= number_format($totalNavClicks) ?> interaksi
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Grid Indikator Section -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
      <?php if (!empty($navClicks)): ?>
        <?php 
          $rank = 0;
          $barColors = [
            'linear-gradient(90deg, #10b981 0%, #059669 100%)',
            'linear-gradient(90deg, #3b82f6 0%, #2563eb 100%)',
            'linear-gradient(90deg, #f59e0b 0%, #d97706 100%)',
            'linear-gradient(90deg, #8b5cf6 0%, #7c3aed 100%)',
            'linear-gradient(90deg, #06b6d4 0%, #0891b2 100%)',
            'linear-gradient(90deg, #ec4899 0%, #db2777 100%)',
            'linear-gradient(90deg, #64748b 0%, #475569 100%)',
            'linear-gradient(90deg, #94a3b8 0%, #64748b 100%)'
          ];
        ?>
        <?php foreach ($navClicks as $item): ?>
          <?php 
            $rank++;
            $count = (int)$item['click_count'];
            $pct = $totalNavClicks > 0 ? round(($count / $totalNavClicks) * 100, 1) : 0;
            $color = $barColors[($rank - 1) % count($barColors)];
          ?>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
              <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 0.75rem; font-weight: 700; width: 20px; height: 20px; border-radius: 50%; background: <?= $rank <= 3 ? 'var(--admin-primary)' : '#cbd5e1' ?>; color: #fff; display: inline-flex; align-items: center; justify-content: center;">
                  <?= $rank ?>
                </span>
                <i class="bi <?= htmlspecialchars($item['nav_icon'] ?? 'bi-link-45deg') ?>" style="color: var(--admin-primary); font-size: 0.95rem;"></i>
                <strong style="font-size: 0.88rem; color: var(--admin-text);"><?= htmlspecialchars($item['section_title']) ?></strong>
              </div>
              <div style="text-align: right;">
                <span style="font-size: 0.88rem; font-weight: 700; color: var(--admin-text);"><?= number_format($count) ?></span>
                <span style="font-size: 0.75rem; color: var(--admin-text-muted);">(<?= $pct ?>%)</span>
              </div>
            </div>

            <!-- Mini Progress Bar -->
            <div style="height: 6px; width: 100%; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
              <div style="height: 100%; width: <?= $pct ?>%; background: <?= $color ?>; border-radius: 999px; transition: width 0.6s ease;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; color: var(--admin-muted); padding: 20px;">
          Belum ada data klik navigasi header.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ==========================================
     BAGIAN C: LOG AKTIVITAS TERBARU
     ========================================== -->
<div class="admin-card" style="margin-top: 24px;">
  <div class="card-header">
    <div class="card-title-group">
      <div class="card-section-icon-badge">
        <i class="bi bi-clock-history"></i>
      </div>
      <div class="card-title-meta">
        <h2 style="font-size:1.1rem; font-weight:700; color:var(--admin-text); margin:0;">Aktivitas Sistem Terbaru (Activity Logs)</h2>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/admin/monitoring/index.php" class="btn-admin btn-admin-secondary btn-admin-sm">Lihat Semua Logs</a>
  </div>

  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Aksi</th>
          <th>Modul</th>
          <th>Waktu</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recentLogs)): ?>
          <?php foreach ($recentLogs as $log): ?>
            <tr>
              <td><strong><?= htmlspecialchars($log['user_name']) ?></strong></td>
              <td><?= htmlspecialchars($log['action']) ?></td>
              <td><span class="badge badge-info"><?= htmlspecialchars($log['module']) ?></span></td>
              <td><?= date('d M Y H:i', strtotime($log['created_at'])) ?></td>
              <td>
                <span class="badge badge-<?= strtolower($log['status']) === 'success' ? 'success' : 'danger' ?>">
                  <?= htmlspecialchars($log['status']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center; color:var(--admin-muted); padding:24px;">Belum ada aktivitas tercatat.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Floating Action Group -->
<div class="floating-action-group">
  <button id="adminScrollTopBtn" class="btn-float btn-float-top" title="Kembali ke Atas" aria-label="Scroll to top" style="display:none;">
    <i class="bi bi-chevron-up"></i>
  </button>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
