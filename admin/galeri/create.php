<?php
/**
 * CMS Upload Foto Galeri Baru
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? 'Kegiatan');

    if (empty($title)) {
        setFlash('danger', 'Judul foto wajib diisi!');
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        setFlash('danger', 'Silakan pilih file foto untuk diupload!');
    } else {
        $uploadResult = uploadImage($_FILES['image'], 'galeri');
        if ($uploadResult['status']) {
            try {
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("INSERT INTO galeri (title, category, image) VALUES (:title, :category, :image)");
                $stmt->execute([
                    ':title'    => $title,
                    ':category' => $category,
                    ':image'    => $uploadResult['filename']
                ]);

                logActivity($_SESSION['admin_username'], "Upload Foto Galeri: $title", 'Galeri', 'Success');
                setFlash('success', 'Foto galeri berhasil diupload!');
                header('Location: index.php');
                exit;
            } catch (Exception $e) {
                setFlash('danger', 'Gagal menyimpan foto: ' . $e->getMessage());
            }
        } else {
            setFlash('danger', $uploadResult['message']);
        }
    }
}

$pageTitle = 'Upload Foto Galeri Baru';
$activeMenu = 'galeri';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-cloud-upload"></i> Form Upload Foto Galeri</div>
    <a href="index.php" class="btn-admin btn-admin-secondary btn-admin-sm">&larr; Kembali</a>
  </div>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Judul Dokumentasi Foto *</label>
          <input type="text" name="title" class="form-control" placeholder="Contoh: Praktikum Sains di Kebun Organik" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Kategori *</label>
          <select name="category" class="form-control" style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
            <option value="Kegiatan">Kegiatan</option>
            <option value="Outbound">Outbound</option>
            <option value="Lingkungan">Lingkungan</option>
            <option value="Prestasi">Prestasi</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Pilih File Gambar (Upload Image) *</label>
          <input type="file" name="image" accept="image/*" data-preview="galPreview" required style="padding:8px;">
          <div class="image-preview-container" id="galPreview" style="margin-top:10px; width:200px; height:120px;">
            <span style="color:var(--admin-muted); font-size:0.8rem;">Preview Foto</span>
          </div>
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-cloud-upload"></i> Upload Foto
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
