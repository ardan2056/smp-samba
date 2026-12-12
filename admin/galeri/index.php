<?php
/**
 * CMS Galeri Module Index
 * SMP Sekolah Alam
 */

$pageTitle = 'Kelola Galeri Foto';
$activeMenu = 'galeri';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = getDBConnection();

$perPage = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$totalItems = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $pdo->prepare("SELECT * FROM galeri ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$galeriList = $stmt->fetchAll();
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-images"></i> Galeri Foto Dokumentasi</div>
    <div style="display:flex; gap:12px; align-items:center;">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="tableSearch" placeholder="Cari foto galeri...">
      </div>
      <a href="create.php" class="btn-admin btn-admin-primary">
        <i class="bi bi-plus-lg"></i> Upload Foto Baru
      </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="100">Gambar</th>
          <th>Judul Foto</th>
          <th>Kategori</th>
          <th>Tanggal Upload</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($galeriList)): ?>
          <?php foreach ($galeriList as $g): ?>
            <tr>
              <td>
                <img src="<?= !empty($g['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $g['image']) ? BASE_URL . '/assets/uploads/' . htmlspecialchars($g['image']) : BASE_URL . '/assets/uploads/galeri-1.jpg' ?>" class="table-img" alt="Foto">
              </td>
              <td><strong><?= htmlspecialchars($g['title']) ?></strong></td>
              <td><span class="badge badge-info"><?= htmlspecialchars($g['category']) ?></span></td>
              <td><?= date('d M Y H:i', strtotime($g['created_at'])) ?></td>
              <td>
                <a href="edit.php?id=<?= $g['id'] ?>" class="btn-admin btn-admin-secondary btn-admin-sm" title="Edit Data">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="delete.php?id=<?= $g['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm btn-delete-confirm" title="Hapus Data">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center; color:var(--admin-muted);">Belum ada foto galeri.</td></tr>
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
