<?php
/**
 * CMS Testimoni Module Index
 * SMP Sekolah Alam
 */

$pageTitle = 'Kelola Testimoni Siswa & Wali';
$activeMenu = 'testimoni';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = getDBConnection();

$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$totalItems = $pdo->query("SELECT COUNT(*) FROM testimoni")->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $pdo->prepare("SELECT * FROM testimoni ORDER BY order_num ASC, id ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$testimoniList = $stmt->fetchAll();
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-chat-quote"></i> Daftar Testimoni Siswa &amp; Orang Tua</div>
    <div style="display:flex; gap:12px; align-items:center;">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="tableSearch" placeholder="Cari testimoni...">
      </div>
      <a href="create.php" class="btn-admin btn-admin-primary">
        <i class="bi bi-plus-lg"></i> Tambah Testimoni Baru
      </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="70">Foto</th>
          <th>Nama Lengkap</th>
          <th>Peran / Status</th>
          <th>Isi Testimoni</th>
          <th width="60">Urutan</th>
          <th width="130">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($testimoniList)): ?>
          <?php foreach ($testimoniList as $t): ?>
            <tr>
              <td>
                <img src="<?= !empty($t['photo']) && file_exists(BASE_DIR . '/assets/uploads/' . $t['photo']) ? BASE_URL . '/assets/uploads/' . htmlspecialchars($t['photo']) : BASE_URL . '/assets/uploads/guru-1.jpg' ?>" class="table-img" style="border-radius:50%; width:44px; height:44px; object-fit:cover;" alt="Foto">
              </td>
              <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
              <td><span class="badge badge-info"><?= htmlspecialchars($t['role']) ?></span></td>
              <td style="max-width:320px; font-size:0.875rem; color:var(--admin-text-muted);">
                &ldquo;<?= htmlspecialchars(mb_strimwidth($t['content'], 0, 100, '...')) ?>&rdquo;
              </td>
              <td><?= htmlspecialchars($t['order_num']) ?></td>
              <td>
                <a href="edit.php?id=<?= $t['id'] ?>" class="btn-admin btn-admin-secondary btn-admin-sm" title="Edit Data">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="delete.php?id=<?= $t['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm btn-delete-confirm" title="Hapus Data">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center; color:var(--admin-muted); padding:24px;">Belum ada data testimoni.</td></tr>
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
