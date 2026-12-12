<?php
/**
 * CMS Edit Foto Galeri
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM galeri WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$galeri = $stmt->fetch();

if (!$galeri) {
    setFlash('danger', 'Data foto tidak ditemukan.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? 'Kegiatan');
    $image = $galeri['image'];

    if (empty($title)) {
        setFlash('danger', 'Judul foto wajib diisi!');
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadImage($_FILES['image'], 'galeri');
            if ($uploadResult['status']) {
                if (!empty($galeri['image'])) {
                    deleteUploadedFile($galeri['image']);
                }
                $image = $uploadResult['filename'];
            } else {
                setFlash('danger', $uploadResult['message']);
                header('Location: edit.php?id=' . $id);
                exit;
            }
        }

        try {
            $updateStmt = $pdo->prepare("UPDATE galeri SET title = :title, category = :category, image = :image WHERE id = :id");
            $updateStmt->execute([
                ':title'    => $title,
                ':category' => $category,
                ':image'    => $image,
                ':id'       => $id
            ]);

            logActivity($_SESSION['admin_username'], "Mengubah Foto Galeri: $title", 'Galeri', 'Success');
            setFlash('success', 'Foto galeri berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            setFlash('danger', 'Gagal memperbarui foto: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Edit Foto Galeri';
$activeMenu = 'galeri';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-pencil-square"></i> Edit Data Galeri</div>
    <a href="index.php" class="btn-admin btn-admin-secondary btn-admin-sm">&larr; Kembali</a>
  </div>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Judul Dokumentasi Foto *</label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($galeri['title']) ?>" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Kategori *</label>
          <select name="category" class="form-control" style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
            <option value="Kegiatan" <?= $galeri['category'] === 'Kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
            <option value="Outbound" <?= $galeri['category'] === 'Outbound' ? 'selected' : '' ?>>Outbound</option>
            <option value="Lingkungan" <?= $galeri['category'] === 'Lingkungan' ? 'selected' : '' ?>>Lingkungan</option>
            <option value="Prestasi" <?= $galeri['category'] === 'Prestasi' ? 'selected' : '' ?>>Prestasi</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Ganti Foto (Optional)</label>
          <input type="file" name="image" accept="image/*" data-preview="galEditPreview" style="padding:8px;">
          <div class="image-preview-container" id="galEditPreview" style="margin-top:10px; width:200px; height:120px;">
            <?php if (!empty($galeri['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $galeri['image'])): ?>
              <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($galeri['image']) ?>" alt="Galeri">
            <?php else: ?>
              <span style="color:var(--admin-muted); font-size:0.8rem;">Foto Default</span>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan Perubahan Foto
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
