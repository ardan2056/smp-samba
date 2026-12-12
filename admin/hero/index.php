<?php
/**
 * CMS Hero Section Editor (5 Slides Carousel)
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

// Fetch & ensure 5 Hero Slides exist
$heroSlides = getHeroSlides($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slidesInput = $_POST['slides'] ?? [];
    $hasError = false;

    try {
        foreach ($heroSlides as $id => $currentSlide) {
            $input = $slidesInput[$id] ?? [];

            $title = sanitizeInput($input['title'] ?? $currentSlide['title']);
            $subtitle = sanitizeInput($input['subtitle'] ?? $currentSlide['description']);
            $btn_text = sanitizeInput($input['btn_text'] ?? $currentSlide['btn_text']);
            $btn_link = sanitizeInput($input['btn_link'] ?? $currentSlide['btn_link']);
            $bg_image = $currentSlide['bg_image'] ?? '';

            // Check if a new image was uploaded for this slide (bg_image_1 .. bg_image_5)
            $fileKey = 'bg_image_' . $id;
            if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadResult = uploadImage($_FILES[$fileKey], 'hero');
                if ($uploadResult['status']) {
                    if (!empty($bg_image)) {
                        deleteUploadedFile($bg_image);
                    }
                    $bg_image = $uploadResult['filename'];
                } else {
                    setFlash('danger', "Slide #$id: " . $uploadResult['message']);
                    $hasError = true;
                    break;
                }
            }

            $updateStmt = $pdo->prepare("UPDATE hero SET 
                title = :title, 
                subtitle = :subtitle, 
                bg_image = :bg_image, 
                cta_primary_text = :cta_primary_text, 
                cta_primary_link = :cta_primary_link 
                WHERE id = :id");

            $updateStmt->execute([
                ':title'            => $title,
                ':subtitle'         => $subtitle,
                ':bg_image'         => $bg_image,
                ':cta_primary_text' => $btn_text,
                ':cta_primary_link' => $btn_link,
                ':id'               => $id
            ]);
        }

        if (!$hasError) {
            logActivity($_SESSION['admin_username'], 'Memperbarui 5 Slide Hero Banner', 'Hero', 'Success');
            setFlash('success', 'Seluruh slide Hero Banner berhasil diperbarui!');
        }
    } catch (Exception $e) {
        setFlash('danger', 'Gagal memperbarui Hero Banner: ' . $e->getMessage());
    }

    header('Location: index.php');
    exit;
}

$pageTitle = 'Kelola Hero Banner (5 Slide)';
$activeMenu = 'hero';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<form action="" method="POST" enctype="multipart/form-data">
  <div style="margin-bottom:20px;">
    <p style="margin:0; color:var(--admin-text-muted); font-size:0.9rem;">
      Kelola ke-5 slide gambar latar, judul, deskripsi, dan tombol aksi yang tampil bergantian pada bagian atas (Hero Carousel) halaman utama.
    </p>
  </div>

  <?php foreach ($heroSlides as $id => $slide): ?>
    <div class="admin-card" style="margin-bottom: 24px;">
      <div class="card-header">
        <div class="card-title">
          <i class="bi bi-images"></i> <?= htmlspecialchars($slide['label']) ?>
        </div>
        <span class="badge badge-info">Slide #<?= $id ?></span>
      </div>

      <div class="card-body">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px;">
          <div style="grid-column: 1 / -1;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Judul Hero (Slide #<?= $id ?>) <span style="color:red;">*</span></label>
            <input type="text" name="slides[<?= $id ?>][title]" class="form-control" value="<?= htmlspecialchars($slide['title']) ?>" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
          </div>

          <div style="grid-column: 1 / -1;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Deskripsi Singkat <span style="color:red;">*</span></label>
            <textarea name="slides[<?= $id ?>][subtitle]" class="form-control" rows="2" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($slide['description']) ?></textarea>
          </div>

          <div>
            <label style="display:block; font-weight:600; margin-bottom:8px;">Teks Tombol Aksi <span style="color:red;">*</span></label>
            <input type="text" name="slides[<?= $id ?>][btn_text]" class="form-control" value="<?= htmlspecialchars($slide['btn_text']) ?>" required style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
          </div>

          <div>
            <label style="display:block; font-weight:600; margin-bottom:8px;">Tujuan / Link Tombol Aksi <span style="color:red;">*</span></label>
            <?php
              $linkOptions = [
                '#tentang'     => 'Bagian Tentang Sekolah (#tentang)',
                '#program'     => 'Bagian Program Unggulan (#program)',
                '#galeri'      => 'Bagian Galeri Kegiatan (#galeri)',
                '#testimoni'   => 'Bagian Testimoni (#testimoni)',
                '#faq'         => 'Bagian Pertanyaan / FAQ (#faq)',
                '#kontak'      => 'Bagian Kontak & PPDB (#kontak)',
                '#peta-lokasi' => 'Bagian Peta Lokasi Sekolah (#peta-lokasi)',
              ];
              $currentLink = $slide['btn_link'] ?? '#kontak';
            ?>
            <select name="slides[<?= $id ?>][btn_link]" class="form-control" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid var(--admin-border); background:#fff; appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image:none; cursor:pointer;">
              <?php foreach ($linkOptions as $val => $label): ?>
                <option value="<?= htmlspecialchars($val) ?>" <?= $currentLink === $val ? 'selected' : '' ?>>
                  <?= htmlspecialchars($label) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="grid-column: 1 / -1;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">Gambar Latar Slide #<?= $id ?> (Opsional)</label>
            <input type="file" name="bg_image_<?= $id ?>" accept="image/*" onchange="previewHeroSlide(this, 'heroPreview<?= $id ?>')" style="padding:8px;">
            <small style="display:block; color:var(--admin-text-muted); margin-top:4px;">Biarkan kosong jika tidak ingin mengganti gambar latar saat ini.</small>
            <div class="image-preview-container" id="heroPreview<?= $id ?>" style="margin-top:12px; width:280px; height:140px; border-radius:8px; overflow:hidden; border:1px solid var(--admin-border);">
              <img src="<?= $slide['image'] ?>" alt="Preview Slide <?= $id ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div style="margin-bottom:30px;">
    <button type="submit" class="btn-admin btn-admin-primary">
      <i class="bi bi-save"></i> Simpan Semua Perubahan Hero
    </button>
  </div>
</form>

<script>
function previewHeroSlide(input, previewContainerId) {
  const container = document.getElementById(previewContainerId);
  if (input.files && input.files[0] && container) {
    const reader = new FileReader();
    reader.onload = function(e) {
      container.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%; height:100%; object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
