<?php
/**
 * CMS Tentang Section Editor
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

$stmt = $pdo->query("SELECT * FROM tentang WHERE id = 1 LIMIT 1");
$tentang = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = sanitizeInput($_POST['description'] ?? '');
    $vision = sanitizeInput($_POST['vision'] ?? '');
    $mission = sanitizeInput($_POST['mission'] ?? '');
    $image = $tentang['image'] ?? '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = uploadImage($_FILES['image'], 'tentang');
        if ($uploadResult['status']) {
            if (!empty($tentang['image'])) {
                deleteUploadedFile($tentang['image']);
            }
            $image = $uploadResult['filename'];
        } else {
            setFlash('danger', $uploadResult['message']);
            header('Location: index.php');
            exit;
        }
    }

    try {
        $updateStmt = $pdo->prepare("UPDATE tentang SET 
            description = :description, 
            vision = :vision, 
            mission = :mission, 
            image = :image 
            WHERE id = 1");
        
        $updateStmt->execute([
            ':description' => $description,
            ':vision'      => $vision,
            ':mission'     => $mission,
            ':image'       => $image
        ]);

        logActivity($_SESSION['admin_username'], 'Memperbarui Halaman Tentang', 'Tentang', 'Success');
        setFlash('success', 'Informasi Tentang Sekolah berhasil disimpan!');
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        setFlash('danger', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

$pageTitle = 'Kelola Tentang Sekolah';
$activeMenu = 'tentang';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-info-circle"></i> Edit Deskripsi, Visi, &amp; Misi Sekolah</div>
  </div>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns: 1fr; gap:20px;">
        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Deskripsi Profil Sekolah *</label>
          <textarea name="description" class="form-control" rows="5" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($tentang['description'] ?? '') ?></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Visi Sekolah *</label>
          <textarea name="vision" class="form-control" rows="3" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($tentang['vision'] ?? '') ?></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Misi Sekolah * (Gunakan baris baru untuk daftar poin)</label>
          <textarea name="mission" class="form-control" rows="5" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($tentang['mission'] ?? '') ?></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Foto Profil Utama Tentang Sekolah</label>
          <input type="file" name="image" accept="image/*" data-preview="aboutPreview" style="padding:8px;">
          <div class="image-preview-container" id="aboutPreview" style="margin-top:12px; width:220px; height:140px;">
            <?php if (!empty($tentang['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $tentang['image'])): ?>
              <img src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($tentang['image']) ?>" alt="Tentang Image">
            <?php else: ?>
              <span style="color:var(--admin-muted); font-size:0.85rem;">Foto Default</span>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan Perubahan Tentang
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
