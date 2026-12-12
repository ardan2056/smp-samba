<?php
/**
 * CMS Create Testimoni
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $role = sanitizeInput($_POST['role'] ?? '');
    $content = sanitizeInput($_POST['content'] ?? '');
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $order_num = (int)($_POST['order_num'] ?? 0);
    $photo = '';

    if (empty($name) || empty($role) || empty($content)) {
        setFlash('danger', 'Nama, peran/status, dan isi testimoni wajib diisi!');
    } else {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadImage($_FILES['photo'], 'testimoni');
            if ($uploadResult['status']) {
                $photo = $uploadResult['filename'];
            } else {
                setFlash('danger', $uploadResult['message']);
                header('Location: create.php');
                exit;
            }
        }

        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO testimoni (name, role, content, rating, photo, order_num) VALUES (:name, :role, :content, :rating, :photo, :order_num)");
            $stmt->execute([
                ':name'      => $name,
                ':role'      => $role,
                ':content'   => $content,
                ':rating'    => $rating,
                ':photo'     => $photo,
                ':order_num' => $order_num
            ]);

            logActivity($_SESSION['admin_username'], "Menambah Testimoni: $name", 'Testimoni', 'Success');
            setFlash('success', 'Testimoni baru berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            setFlash('danger', 'Gagal menyimpan testimoni: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Tambah Testimoni Baru';
$activeMenu = 'testimoni';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-plus-circle"></i> Tambah Testimoni Baru</div>
    <a href="index.php" class="btn-admin btn-admin-secondary">
      <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
  </div>

  <div class="card-body">
    <form action="create.php" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
        <div class="form-group">
          <label for="name">Nama Lengkap <span style="color:red;">*</span></label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Bambang Sudiro / Anindya Putri" required>
        </div>

        <div class="form-group">
          <label for="role">Peran / Status <span style="color:red;">*</span></label>
          <input type="text" id="role" name="role" class="form-control" placeholder="Contoh: Orang Tua Siswa Kelas 8 / Alumni 2024" required>
        </div>
      </div>

      <div class="form-group">
        <label for="order_num">Urutan Tampil</label>
        <input type="number" id="order_num" name="order_num" class="form-control" value="0">
      </div>

      <div class="form-group">
        <label for="content">Isi Testimoni / Pengalaman Belajar <span style="color:red;">*</span></label>
        <textarea id="content" name="content" class="form-control" rows="4" placeholder="Tuliskan ulasan atau cerita pengalaman nyata siswa/wali murid..." required></textarea>
      </div>

      <div class="form-group">
        <label for="photo">Foto / Avatar Profil</label>
        <input type="file" id="photo" name="photo" class="form-control" accept="image/*" onchange="previewImage(this, 'photoPreview')">
        <small style="color:var(--admin-text-muted);">Format didukung: JPG, PNG, WEBP. Maksimal 5MB.</small>
        <div style="margin-top:12px;">
          <img id="photoPreview" src="#" alt="Preview Foto" style="display:none; max-width:120px; border-radius:50%; width:80px; height:80px; object-fit:cover; border:2px solid #ddd;">
        </div>
      </div>

      <div style="margin-top:24px; display:flex; gap:12px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan Testimoni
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
