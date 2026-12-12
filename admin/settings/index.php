<?php
/**
 * CMS Settings Page
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();
$settings = getSettings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_name = sanitizeInput($_POST['school_name'] ?? '');
    $tagline = sanitizeInput($_POST['tagline'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $facebook = sanitizeInput($_POST['facebook'] ?? '#');
    $instagram = sanitizeInput($_POST['instagram'] ?? '#');
    $youtube = sanitizeInput($_POST['youtube'] ?? '#');
    $gmaps_url = sanitizeInput($_POST['gmaps_url'] ?? 'https://maps.app.goo.gl/JGkPs29u52B4u3gv5');
    $map_iframe = trim($_POST['map_iframe'] ?? '');
    
    // Auto-generate or convert iframe if empty or if user pasted a URL instead of iframe
    if (empty($map_iframe) && !empty($gmaps_url)) {
        $map_iframe = convertGmapsToEmbed($gmaps_url);
    } elseif (!empty($map_iframe) && stripos($map_iframe, '<iframe') === false) {
        $map_iframe = convertGmapsToEmbed($map_iframe);
    }
    
    $logo = $settings['logo'] ?? '';
    
    // Popup Modal Settings
    $popup_enabled = isset($_POST['popup_enabled']) ? 1 : 0;
    $popup_title = sanitizeInput($_POST['popup_title'] ?? 'Maklumat Pelayanan');
    $popup_image = $settings['popup_image'] ?? 'maklumat-pelayanan.png';

    // Handle Reset Logo to default SAMBA logo
    if (!empty($_POST['reset_logo'])) {
        if (!empty($settings['logo'])) {
            deleteUploadedFile($settings['logo']);
        }
        $logo = 'logo-samba.png';
    } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = uploadImage($_FILES['logo'], 'settings');
        if ($uploadResult['status']) {
            if (!empty($settings['logo'])) {
                deleteUploadedFile($settings['logo']);
            }
            $logo = $uploadResult['filename'];
        } else {
            setFlash('danger', $uploadResult['message']);
            header('Location: index.php');
            exit;
        }
    }

    // Handle Reset / Upload Popup Poster Image
    if (!empty($_POST['reset_popup_image'])) {
        if (!empty($settings['popup_image'])) {
            deleteUploadedFile($settings['popup_image']);
        }
        $popup_image = 'maklumat-pelayanan.png';
    } elseif (isset($_FILES['popup_image']) && $_FILES['popup_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadPopup = uploadImage($_FILES['popup_image'], 'settings');
        if ($uploadPopup['status']) {
            if (!empty($settings['popup_image'])) {
                deleteUploadedFile($settings['popup_image']);
            }
            $popup_image = $uploadPopup['filename'];
        } else {
            setFlash('danger', $uploadPopup['message']);
            header('Location: index.php');
            exit;
        }
    }

    try {
        $updateStmt = $pdo->prepare("UPDATE settings SET 
            school_name = :school_name, 
            tagline = :tagline, 
            logo = :logo, 
            address = :address, 
            phone = :phone, 
            email = :email, 
            facebook = :facebook, 
            instagram = :instagram, 
            youtube = :youtube, 
            gmaps_url = :gmaps_url,
            map_iframe = :map_iframe,
            popup_enabled = :popup_enabled,
            popup_image = :popup_image,
            popup_title = :popup_title
            WHERE id = 1");
        
        $updateStmt->execute([
            ':school_name'   => $school_name,
            ':tagline'       => $tagline,
            ':logo'          => $logo,
            ':address'       => $address,
            ':phone'         => $phone,
            ':email'         => $email,
            ':facebook'      => $facebook,
            ':instagram'     => $instagram,
            ':youtube'       => $youtube,
            ':gmaps_url'     => $gmaps_url,
            ':map_iframe'    => $map_iframe,
            ':popup_enabled' => $popup_enabled,
            ':popup_image'   => $popup_image,
            ':popup_title'   => $popup_title
        ]);

        logActivity($_SESSION['admin_username'] ?? 'Admin', 'Memperbarui Pengaturan Website', 'Settings', 'Success');
        setFlash('success', 'Pengaturan website berhasil diperbarui!');
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        setFlash('danger', 'Gagal memperbarui pengaturan: ' . $e->getMessage());
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Pengaturan Web Sekolah';
$activeMenu = 'settings';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card" style="margin-bottom: 24px;">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-megaphone-fill" style="color:var(--admin-primary);"></i> Pengaturan Pop-up Informasi / Poster (Maklumat Pelayanan)</div>
  </div>
  <div class="card-body">
    <p style="color:var(--admin-muted); font-size:0.9rem; margin-bottom:20px;">
      Pop-up modal ini akan muncul secara otomatis segera setelah animasi preloader (2 detik) selesai dimuat di halaman utama. Pengunjung dapat menutupnya dengan menekan tanda <strong>(X)</strong> atau area luar poster.
    </p>

    <form action="" method="POST" enctype="multipart/form-data">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        
        <!-- Toggle Aktifkan Pop-up -->
        <div style="grid-column: span 2; background:#f8fafc; padding:16px 20px; border-radius:12px; border:1px solid var(--admin-border);">
          <label style="display:flex; align-items:center; gap:12px; cursor:pointer; font-weight:600; color:var(--admin-dark); font-size:1rem; margin-bottom:0;">
            <input type="checkbox" name="popup_enabled" value="1" <?= (!isset($settings['popup_enabled']) || $settings['popup_enabled'] == 1) ? 'checked' : '' ?> style="width:20px; height:20px; accent-color:var(--admin-primary);">
            <span>Aktifkan Pop-up Informasi / Poster setelah Preloader selesai</span>
          </label>
          <small style="display:block; color:var(--admin-muted); margin-left:32px; margin-top:4px;">
            Centang untuk menampilkan poster informasi (Maklumat Pelayanan) kepada pengunjung website.
          </small>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Judul / Keterangan Poster</label>
          <input type="text" name="popup_title" class="form-control" value="<?= htmlspecialchars($settings['popup_title'] ?? 'Maklumat Pelayanan') ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Ganti Gambar Poster / Informasi</label>
          <input type="file" name="popup_image" id="popupUploadInput" accept="image/png,image/jpeg,image/webp" style="width:100%; padding:8px; border:1px solid var(--admin-border); border-radius:8px; background:#fff;">
          <small style="display:block; color:var(--admin-muted); margin-top:5px; font-size:0.8rem;">
            Format yang didukung: PNG, JPG, WEBP (Rekomendasi rasio 4:3 atau portrait, maks. 5MB).
          </small>
        </div>

        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Preview Poster Saat Ini</label>
          <div style="display:flex; align-items:flex-start; gap:20px;">
            <div id="popupPreviewBox" style="width:260px; max-height:200px; border:2px dashed var(--admin-border); border-radius:12px; display:flex; align-items:center; justify-content:center; padding:10px; background:#fafafa; overflow:hidden;">
              <img src="<?= getPopupImageUrl($settings) ?>" alt="Popup Poster Preview" id="popupPreviewImg" style="max-width:100%; max-height:180px; object-fit:contain; border-radius:6px;">
            </div>
            
            <?php if (!empty($settings['popup_image']) && $settings['popup_image'] !== 'maklumat-pelayanan.png'): ?>
              <div style="margin-top:10px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:0.85rem; color:#ef4444; cursor:pointer; font-weight:500;">
                  <input type="checkbox" name="reset_popup_image" value="1">
                  <span>Reset ke Poster Standar (Maklumat Pelayanan)</span>
                </label>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>

      <hr style="margin: 30px 0; border: none; border-top: 1px solid var(--admin-border);">

      <div class="card-title" style="margin-bottom:20px; font-size:1.15rem;"><i class="bi bi-gear-wide-connected"></i> Pengaturan Informasi Utama Sekolah</div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Nama Sekolah *</label>
          <input type="text" name="school_name" class="form-control" value="<?= htmlspecialchars($settings['school_name'] ?? 'SMP Sekolah Alam') ?>" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Slogan / Tagline Sekolah</label>
          <input type="text" name="tagline" class="form-control" value="<?= htmlspecialchars($settings['tagline'] ?? '') ?>" style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Alamat Lengkap *</label>
          <textarea name="address" class="form-control" rows="2" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"><?= htmlspecialchars($settings['address'] ?? '') ?></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Nomor Telepon / WhatsApp *</label>
          <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($settings['phone'] ?? '') ?>" required style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Email Resmi *</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($settings['email'] ?? '') ?>" required style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Facebook URL</label>
          <input type="text" name="facebook" class="form-control" value="<?= htmlspecialchars($settings['facebook'] ?? '#') ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Instagram URL</label>
          <input type="text" name="instagram" class="form-control" value="<?= htmlspecialchars($settings['instagram'] ?? '#') ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">YouTube URL</label>
          <input type="text" name="youtube" class="form-control" value="<?= htmlspecialchars($settings['youtube'] ?? '#') ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Ganti Logo Sekolah (Website, Preloader & Admin)</label>
          <input type="file" name="logo" id="logoUploadInput" accept="image/png,image/jpeg,image/webp,image/svg+xml" style="width:100%; padding:8px; border:1px solid var(--admin-border); border-radius:8px; background:#fff;">
          <small style="display:block; color:var(--admin-muted); margin-top:5px; font-size:0.8rem;">
            Format yang didukung: PNG, JPG, WEBP, SVG (Maks. 5MB). Logo ini otomatis dipakai di Preloader, Navbar, Favicon, Footer, dan Admin Panel.
          </small>
          
          <div style="margin-top:12px; display:flex; align-items:center; gap:16px;">
            <div class="image-preview-container" id="logoPreviewBox" style="width:220px; height:75px; border:2px dashed var(--admin-border); border-radius:12px; display:flex; align-items:center; justify-content:center; padding:8px 16px; background:#fafafa; overflow:hidden;">
              <img src="<?= getLogoUrl($settings) ?>" alt="Logo Preview" id="logoPreviewImg" style="max-width:100%; max-height:100%; object-fit:contain;">
            </div>
            
            <?php if (!empty($settings['logo']) && $settings['logo'] !== 'logo-samba.png' && $settings['logo'] !== 'logo.svg'): ?>
              <div>
                <label style="display:flex; align-items:center; gap:8px; font-size:0.85rem; color:#ef4444; cursor:pointer; font-weight:500;">
                  <input type="checkbox" name="reset_logo" value="1">
                  <span>Reset ke Logo Standar (SAMBA)</span>
                </label>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Link Google Maps (Tautan Buka di GMaps / Share Link)</label>
          <input type="text" id="gmapsUrlInput" name="gmaps_url" class="form-control" value="<?= htmlspecialchars($settings['gmaps_url'] ?? 'https://maps.app.goo.gl/JGkPs29u52B4u3gv5') ?>" placeholder="https://maps.app.goo.gl/..." style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
          <small style="display:block; color:var(--admin-muted); margin-top:5px; font-size:0.8rem;">
            Tautan share/bagikan Google Maps sekolah. Tautan ini digunakan untuk tombol "Buka di Google Maps".
          </small>
        </div>

        <div style="grid-column: span 2;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <label style="font-weight:600; margin:0;">Embed Code Google Maps (Iframe)</label>
            <button type="button" id="btnSyncMap" class="btn-admin btn-admin-sm" style="background:#e8f5e9; color:#2e7d32; border:1px solid #a5d6a7; padding:4px 10px; font-size:0.8rem; border-radius:6px; cursor:pointer;">
              <i class="bi bi-arrow-repeat"></i> Generate Iframe dari Link / Alamat
            </button>
          </div>
          <textarea id="mapIframeInput" name="map_iframe" class="form-control" rows="3" placeholder="&lt;iframe src=...&gt;&lt;/iframe&gt; atau tempel link Google Maps di sini" style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border); font-family:monospace; font-size:0.85rem;"><?= htmlspecialchars($settings['map_iframe'] ?? '') ?></textarea>
          <small style="display:block; color:var(--admin-muted); margin-top:5px; font-size:0.8rem;">
            Dapat berupa tag &lt;iframe&gt; lengkap dari Google Maps atau link share maps. Sistem akan otomatis memformat dan menampilkan peta di halaman depan.
          </small>

          <!-- Live Preview Box -->
          <div style="margin-top:16px;">
            <label style="display:block; font-weight:600; margin-bottom:8px; font-size:0.85rem; color:var(--admin-muted);">
              <i class="bi bi-eye"></i> Pratinjau Tampilan Peta:
            </label>
            <div id="mapPreviewContainer" style="width:100%; height:260px; border-radius:10px; overflow:hidden; border:1px solid var(--admin-border); background:#f8fafc;">
              <?= getMapIframe($settings) ?>
            </div>
          </div>
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan Pengaturan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Logo Preview
  document.getElementById('logoUploadInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(evt) {
        const previewImg = document.getElementById('logoPreviewImg');
        if (previewImg) {
          previewImg.src = evt.target.result;
        }
      };
      reader.readAsDataURL(file);
    }
  });

  // Popup Poster Preview
  document.getElementById('popupUploadInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(evt) {
        const previewImg = document.getElementById('popupPreviewImg');
        if (previewImg) {
          previewImg.src = evt.target.result;
        }
      };
      reader.readAsDataURL(file);
    }
  });

  // Map Iframe Live Preview & Sync Helper
  const mapIframeInput = document.getElementById('mapIframeInput');
  const gmapsUrlInput = document.getElementById('gmapsUrlInput');
  const mapPreviewContainer = document.getElementById('mapPreviewContainer');
  const btnSyncMap = document.getElementById('btnSyncMap');

  function updateMapPreview(val) {
    val = (val || '').trim();
    if (!val) {
      const gUrl = gmapsUrlInput ? gmapsUrlInput.value.trim() : '';
      if (gUrl) {
        val = gUrl;
      }
    }
    if (!val) return;

    if (val.includes('<iframe') && val.includes('src=')) {
      const srcMatch = val.match(/src=["']([^"']+)["']/i);
      if (srcMatch && srcMatch[1]) {
        mapPreviewContainer.innerHTML = `<iframe src="${srcMatch[1]}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
      }
    } else if (val.includes('google.com/maps') || val.includes('goo.gl')) {
      if (val.includes('/embed')) {
        mapPreviewContainer.innerHTML = `<iframe src="${val}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
      } else {
        const embedSrc = `https://maps.google.com/maps?q=${encodeURIComponent(val)}&output=embed`;
        mapPreviewContainer.innerHTML = `<iframe src="${embedSrc}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
      }
    }
  }

  mapIframeInput?.addEventListener('input', function() {
    updateMapPreview(this.value);
  });

  btnSyncMap?.addEventListener('click', function() {
    const gUrl = gmapsUrlInput?.value.trim();
    const address = document.querySelector('textarea[name="address"]')?.value.trim();
    const query = gUrl || address || 'Sekolah Alam';
    
    if (gUrl && gUrl.includes('google.com/maps/embed')) {
      mapIframeInput.value = `<iframe src="${gUrl}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
    } else {
      const embedSrc = `https://maps.google.com/maps?q=${encodeURIComponent(query)}&output=embed`;
      mapIframeInput.value = `<iframe src="${embedSrc}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`;
    }
    updateMapPreview(mapIframeInput.value);
  });
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
