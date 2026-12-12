<?php
/**
 * CMS Edit Program
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM program WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$program = $stmt->fetch();

if (!$program) {
    setFlash('danger', 'Program tidak ditemukan.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $icon = sanitizeInput($_POST['icon'] ?? 'book-open');
    $order_num = (int)($_POST['order_num'] ?? 0);

    if (empty($title) || empty($description)) {
        setFlash('danger', 'Judul dan deskripsi program wajib diisi!');
    } else {
        try {
            $updateStmt = $pdo->prepare("UPDATE program SET title = :title, description = :description, icon = :icon, order_num = :order_num WHERE id = :id");
            $updateStmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':icon'        => $icon,
                ':order_num'   => $order_num,
                ':id'          => $id
            ]);

            logActivity($_SESSION['admin_username'], "Mengubah Program: $title", 'Program', 'Success');
            setFlash('success', 'Program berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            setFlash('danger', 'Gagal memperbarui program: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Edit Program Unggulan';
$activeMenu = 'program';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-pencil-square"></i> Edit Data Program</div>
    <a href="index.php" class="btn-admin btn-admin-secondary btn-admin-sm">&larr; Kembali</a>
  </div>
  <div class="card-body">
    <form action="" method="POST">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Judul Program *</label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($program['title']) ?>" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Deskripsi Program *</label>
          <textarea name="description" class="form-control" rows="4" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($program['description']) ?></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Ikon Bootstrap (Icon Code)</label>
          <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($program['icon']) ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Urutan Tampilan</label>
          <input type="number" name="order_num" class="form-control" value="<?= htmlspecialchars($program['order_num']) ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan Perubahan Program
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
