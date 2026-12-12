<?php
/**
 * CMS Edit Testimoni
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM testimoni WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$testi = $stmt->fetch();

if (!$testi) {
    setFlash('danger', 'Data testimoni tidak ditemukan.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $role = sanitizeInput($_POST['role'] ?? '');
    $content = sanitizeInput($_POST['content'] ?? '');
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $order_num = (int)($_POST['order_num'] ?? 0);
    $photo = $testi['photo'];

    if (empty($name) || empty($role) || empty($content)) {
        setFlash('danger', 'Nama, peran/status, dan isi testimoni wajib diisi!');
    } else {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadImage($_FILES['photo'], 'testimoni');
            if ($uploadResult['status']) {
                if (!empty($testi['photo'])) {
                    deleteUploadedFile($testi['photo']);
                }
                $photo = $uploadResult['filename'];
            } else {
                setFlash('danger', $uploadResult['message']);
                header('Location: edit.php?id=' . $id);
                exit;
            }
        }

        try {
            $updateStmt = $pdo->prepare("UPDATE testimoni SET name = :name, role = :role, content = :content, rating = :rating, photo = :photo, order_num = :order_num WHERE id = :id");
            $updateStmt->execute([
                ':name'      => $name,
                ':role'      => $role,
                ':content'   => $content,
                ':rating'    => $rating,
                ':photo'     => $photo,
                ':order_num' => $order_num,
                ':id'        => $id
            ]);

            logActivity($_SESSION['admin_username'], "Mengubah Testimoni: $name", 'Testimoni', 'Success');
            setFlash('success', 'Data testimoni berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            setFlash('danger', 'Gagal memperbarui testimoni: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Edit Testimoni';
$activeMenu = 'testimoni';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-pencil-square"></i> Edit Data Testimoni</div>
    <a href="index.php" class="btn-admin btn-admin-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
  </div>

  <div class="card-body">
    <form action="edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
        <div class="form-group">
          <label for="name">Nama Lengkap <span style="color:red;">*</span></label>
          <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($testi['name']) ?>" required>
        </div>

        <div class="form-group">
          <label for="role">Peran / Status <span style="color:red;">*</span></label>
          <input type="text" id="role" name="role" class="form-control" value="<?= htmlspecialchars($testi['role']) ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="order_num">Urutan Tampil</label>
        <input type="number" id="order_num" name="order_num" class="form-control" value="<?= htmlspecialchars($testi['order_num']) ?>">
      </div>

      <div class="form-group">
        <label for="content">Isi Testimoni / Pengalaman Belajar <span style="color:red;">*</span></label>
        <textarea id="content" name="content" class="form-control" rows="4" required><?= htmlspecialchars($testi['content']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="photo">Ganti Foto / Avatar Profil</label>
        <input type="file" id="photo" name="photo" class="form-control" accept="image/*" onchange="previewImage(this, 'photoPreview')">
        <small style="color:var(--admin-text-muted);">Biarkan kosong jika tidak ingin mengubah foto saat ini.</small>

        <div style="margin-top:12px; display:flex; align-items:center; gap:16px;">
          <div>
            <span style="display:block; font-size:0.8rem; color:var(--admin-text-muted); margin-bottom:4px;">Foto Saat Ini:</span>
            <img src="<?= !empty($testi['photo']) && file_exists(BASE_DIR . '/assets/uploads/' . $testi['photo']) ? BASE_URL . '/assets/uploads/' . htmlspecialchars($testi['photo']) : BASE_URL . '/assets/uploads/guru-1.jpg' ?>" style="width:70px; height:70px; border-radius:50%; object-fit:cover; border:2px solid #ddd;" alt="Foto Saat Ini">
          </div>
          <div>
            <span style="display:block; font-size:0.8rem; color:var(--admin-text-muted); margin-bottom:4px;">Preview Baru:</span>
            <img id="photoPreview" src="#" alt="Preview Foto" style="display:none; width:70px; height:70px; border-radius:50%; object-fit:cover; border:2px solid var(--admin-primary);">
          </div>
        </div>
      </div>

      <div style="margin-top:24px; display:flex; gap:12px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Perbarui Testimoni
        </button>
        <a href="index.php" class="btn-admin btn-admin-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<script>
function previewImage(input, previewId) {
  const preview = document.getElementById(previewId);
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
