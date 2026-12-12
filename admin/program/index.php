<?php
/**
 * CMS Program Module Index
 * SMP Sekolah Alam
 */

$pageTitle = 'Kelola Program Unggulan';
$activeMenu = 'program';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = getDBConnection();

// Pagination setup
$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$totalItems = $pdo->query("SELECT COUNT(*) FROM program")->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $pdo->prepare("SELECT * FROM program ORDER BY order_num ASC, id ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$programs = $stmt->fetchAll();
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-book"></i> Daftar Program Unggulan</div>
    <div style="display:flex; gap:12px; align-items:center;">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="tableSearch" placeholder="Cari program...">
      </div>
      <a href="create.php" class="btn-admin btn-admin-primary">
        <i class="bi bi-plus-lg"></i> Tambah Program Baru
      </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="60">Urutan</th>
          <th width="80">Ikon</th>
          <th>Judul Program</th>
          <th>Deskripsi</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($programs)): ?>
          <?php foreach ($programs as $prog): ?>
            <tr>
              <td><span class="badge badge-info"><?= htmlspecialchars($prog['order_num']) ?></span></td>
              <td><i class="bi bi-<?= htmlspecialchars($prog['icon']) ?>" style="font-size:1.5rem; color:var(--admin-primary);"></i></td>
              <td><strong><?= htmlspecialchars($prog['title']) ?></strong></td>
              <td><?= htmlspecialchars($prog['description']) ?></td>
              <td>
                <a href="edit.php?id=<?= $prog['id'] ?>" class="btn-admin btn-admin-secondary btn-admin-sm" title="Edit Data">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="delete.php?id=<?= $prog['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm btn-delete-confirm" title="Hapus Data">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center; color:var(--admin-muted);">Belum ada program tersimpan.</td></tr>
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
