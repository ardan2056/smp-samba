<?php
/**
 * CMS FAQ Module Index
 * SMP Sekolah Alam
 */

$pageTitle = 'Kelola Pertanyaan FAQ';
$activeMenu = 'faq';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = getDBConnection();

$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$totalItems = $pdo->query("SELECT COUNT(*) FROM faq")->fetchColumn();
$totalPages = ceil($totalItems / $perPage);

$stmt = $pdo->prepare("SELECT * FROM faq ORDER BY order_num ASC, id ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$faqList = $stmt->fetchAll();
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-question-circle"></i> Daftar Pertanyaan FAQ</div>
    <div style="display:flex; gap:12px; align-items:center;">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="tableSearch" placeholder="Cari FAQ...">
      </div>
      <a href="create.php" class="btn-admin btn-admin-primary">
        <i class="bi bi-plus-lg"></i> Tambah FAQ Baru
      </a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="60">Urutan</th>
          <th>Pertanyaan</th>
          <th>Jawaban</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($faqList)): ?>
          <?php foreach ($faqList as $f): ?>
            <tr>
              <td><span class="badge badge-info"><?= htmlspecialchars($f['order_num']) ?></span></td>
              <td><strong><?= htmlspecialchars($f['question']) ?></strong></td>
              <td><?= htmlspecialchars($f['answer']) ?></td>
              <td>
                <a href="edit.php?id=<?= $f['id'] ?>" class="btn-admin btn-admin-secondary btn-admin-sm" title="Edit Data">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="delete.php?id=<?= $f['id'] ?>" class="btn-admin btn-admin-danger btn-admin-sm btn-delete-confirm" title="Hapus Data">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" style="text-align:center; color:var(--admin-muted);">Belum ada data FAQ.</td></tr>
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
