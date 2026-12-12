<?php
/**
 * Utility Functions & Helpers
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

// Sanitize user inputs
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

// Log system activity into activity_logs table
function logActivity($userName, $action, $module, $status = 'Success') {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_name, action, module, status) VALUES (:user_name, :action, :module, :status)");
        $stmt->execute([
            ':user_name' => $userName ?: 'System',
            ':action'    => $action,
            ':module'    => $module,
            ':status'    => $status
        ]);
    } catch (Exception $e) {
        // Silently fail logging if database issue occurs
    }
}

// Get global school settings
function getSettings() {
    static $settings = null;
    if ($settings === null) {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
            $settings = $stmt->fetch();

            if (!$settings) {
                $settings = [
                    'school_name' => 'SMP Sekolah Alam Balikpapan',
                    'tagline' => 'Menumbuhkan Generasi Berkarakter, Cerdas, dan Peduli Lingkungan',
                    'logo' => 'logo-samba.png',
                    'address' => 'Jl. Syarifuddin Yoes, Sepinggan, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur',
                    'phone' => '+62 812-3456-7890',
                    'email' => 'info@sekolahalambalikpapan.sch.id',
                    'facebook' => '#',
                    'instagram' => '#',
                    'youtube' => '#',
                    'map_iframe' => '',
                    'popup_enabled' => 1,
                    'popup_image' => 'maklumat-pelayanan.png',
                    'popup_title' => 'Maklumat Pelayanan'
                ];
            } else {
                // Auto-migrate legacy default Bogor address to Balikpapan
                if ($settings['address'] === 'Jl. Green Valley No. 45, Alam Asri, Kota Bogor, Jawa Barat 16111') {
                    $newAddr = 'Jl. Syarifuddin Yoes, Sepinggan, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur';
                    try {
                        $uAddr = $pdo->prepare("UPDATE settings SET address = :addr WHERE id = 1");
                        $uAddr->execute([':addr' => $newAddr]);
                    } catch (Exception $e) {}
                    $settings['address'] = $newAddr;
                }
                // Auto-migrate legacy logo.svg to logo-samba.png
                if (empty($settings['logo']) || $settings['logo'] === 'logo.svg') {
                    try {
                        $uLogo = $pdo->prepare("UPDATE settings SET logo = 'logo-samba.png' WHERE id = 1");
                        $uLogo->execute();
                    } catch (Exception $e) {}
                    $settings['logo'] = 'logo-samba.png';
                }
                // Ensure default values if keys not present
                if (!isset($settings['popup_enabled'])) $settings['popup_enabled'] = 1;
                if (empty($settings['popup_image'])) $settings['popup_image'] = 'maklumat-pelayanan.png';
                if (empty($settings['popup_title'])) $settings['popup_title'] = 'Maklumat Pelayanan';
            }
        } catch (Exception $e) {
            $settings = [
                'school_name' => 'SMP Sekolah Alam Balikpapan',
                'tagline' => 'Pendidikan Berbasis Alam',
                'address' => 'Jl. Syarifuddin Yoes, Sepinggan, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur',
                'phone' => '+6281234567890',
                'email' => 'info@sekolahalambalikpapan.sch.id',
                'popup_enabled' => 1,
                'popup_image' => 'maklumat-pelayanan.png',
                'popup_title' => 'Maklumat Pelayanan'
            ];
        }
    }
    return $settings;
}

// Get Logo URL (Dynamic from Settings with Fallback)
function getLogoUrl($customSettings = null) {
    $s = $customSettings ?: getSettings();
    $logo = !empty($s['logo']) ? trim($s['logo']) : '';

    if (!empty($logo) && $logo !== 'logo.svg') {
        // 1. Cek di assets/uploads/ (file hasil upload dari CMS)
        if (file_exists(BASE_DIR . '/assets/uploads/' . $logo)) {
            return BASE_URL . '/assets/uploads/' . htmlspecialchars($logo);
        }
        // 2. Cek di assets/images/ (file logo bawaan/custom assets)
        if (file_exists(BASE_DIR . '/assets/images/' . $logo)) {
            return BASE_URL . '/assets/images/' . htmlspecialchars($logo);
        }
    }

    // Default fallback menggunakan Logo SAMBA
    return BASE_URL . '/assets/images/logo-samba.png';
}

// Get Popup Poster Image URL (Dynamic from Settings with Fallback)
function getPopupImageUrl($customSettings = null) {
    $s = $customSettings ?: getSettings();
    $img = !empty($s['popup_image']) ? trim($s['popup_image']) : '';

    if (!empty($img)) {
        if (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) {
            return htmlspecialchars($img);
        }
        if (file_exists(BASE_DIR . '/assets/uploads/' . $img)) {
            return BASE_URL . '/assets/uploads/' . htmlspecialchars($img);
        }
        if (file_exists(BASE_DIR . '/assets/images/' . $img)) {
            return BASE_URL . '/assets/images/' . htmlspecialchars($img);
        }
    }

    // Default fallback to maklumat-pelayanan only if the file actually exists
    if (file_exists(BASE_DIR . '/assets/images/maklumat-pelayanan.png')) {
        return BASE_URL . '/assets/images/maklumat-pelayanan.png';
    }
    if (file_exists(BASE_DIR . '/assets/uploads/maklumat-pelayanan.png')) {
        return BASE_URL . '/assets/uploads/maklumat-pelayanan.png';
    }
    return '';
}

/**
 * Convert any Google Maps link, share shortlink, place URL, or iframe into a standard embed iframe HTML
 */
function convertGmapsToEmbed($input) {
    $input = trim((string)$input);
    if (empty($input)) {
        return '';
    }

    // 1. If it's an <iframe> tag, extract src
    if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $input, $m)) {
        $src = $m[1];
        return '<iframe src="' . htmlspecialchars($src) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }

    // 2. If it's already an embed URL
    if (strpos($input, '/maps/embed') !== false || strpos($input, 'output=embed') !== false) {
        return '<iframe src="' . htmlspecialchars($input) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }

    // 3. If it's a shortlink (maps.app.goo.gl or goo.gl/maps)
    if (preg_match('#https?://(maps\.app\.goo\.gl|goo\.gl/maps)/[a-zA-Z0-9_-]+#i', $input)) {
        if (function_exists('curl_init')) {
            $ch = curl_init($input);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 4);
            $header = curl_exec($ch);
            if ($header && preg_match('/Location:\s*([^\r\n]+)/i', $header, $loc)) {
                $input = trim($loc[1]);
            }
        }
    }

    // 4. Parse Google Maps place URL
    if (preg_match('#/maps/place/([^/@]+)/@(-?\d+\.\d+),(-?\d+\.\d+)#i', $input, $m)) {
        $placeName = urldecode($m[1]);
        $lat = $m[2];
        $lng = $m[3];

        if (preg_match('/!1s(0x[a-f0-9]+%3A0x[a-f0-9]+|0x[a-f0-9]+:0x[a-f0-9]+)/i', $input, $hexM)) {
            $hexId = str_replace('%3A', ':', $hexM[1]);
            if (preg_match('/!8m2!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/i', $input, $coordM)) {
                $lat = $coordM[1];
                $lng = $coordM[2];
            }
            $embedUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.895057018318!2d' . $lng . '!3d' . $lat . '!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s' . $hexId . '!2s' . urlencode($placeName) . '!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid';
            return '<iframe src="' . htmlspecialchars($embedUrl) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
        }

        $embedUrl = 'https://maps.google.com/maps?q=' . urlencode($placeName) . '&t=&z=16&ie=UTF8&iwloc=&output=embed';
        return '<iframe src="' . htmlspecialchars($embedUrl) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }

    // 5. Parse coordinates
    if (preg_match('#@(-?\d+\.\d+),(-?\d+\.\d+)#i', $input, $m)) {
        $embedUrl = 'https://maps.google.com/maps?q=' . $m[1] . ',' . $m[2] . '&hl=id&z=16&output=embed';
        return '<iframe src="' . htmlspecialchars($embedUrl) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }

    // 6. Generic query
    $embedUrl = 'https://maps.google.com/maps?q=' . urlencode($input) . '&hl=id&z=16&output=embed';
    return '<iframe src="' . htmlspecialchars($embedUrl) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
}

/**
 * Get formatted Map Iframe for public & admin views
 */
function getMapIframe($customSettings = null) {
    $s = $customSettings ?: getSettings();
    $iframe = !empty($s['map_iframe']) ? trim($s['map_iframe']) : '';
    $gmapsUrl = !empty($s['gmaps_url']) ? trim($s['gmaps_url']) : '';
    $address = !empty($s['address']) ? trim($s['address']) : '';

    if (!empty($iframe)) {
        if (stripos($iframe, '<iframe') !== false) {
            return $iframe;
        }
        return convertGmapsToEmbed($iframe);
    }

    if (!empty($gmapsUrl)) {
        return convertGmapsToEmbed($gmapsUrl);
    }

    if (!empty($address)) {
        return convertGmapsToEmbed($address);
    }

    return '<div style="background:#f4f7f4; height:100%; display:flex; align-items:center; justify-content:center; color:#5A6E63; flex-direction:column; gap:10px;"><i class="bi bi-geo-alt-fill" style="font-size:2.5rem; color:var(--primary);"></i><span>' . htmlspecialchars($address ?: 'Lokasi Sekolah') . '</span></div>';
}

// Upload Image helper
function uploadImage($file, $subFolder = '') {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['status' => false, 'message' => 'Tidak ada file yang dipilih untuk diunggah.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['status' => false, 'message' => 'Ukuran file melebihi batas maksimal server.'];
            case UPLOAD_ERR_PARTIAL:
                return ['status' => false, 'message' => 'File hanya terunggah sebagian. Silakan coba lagi.'];
            default:
                return ['status' => false, 'message' => 'Terjadi kesalahan saat mengunggah file (Kode: ' . $file['error'] . ').'];
        }
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    if (!in_array($extension, $allowedExtensions)) {
        return ['status' => false, 'message' => 'Format file tidak didukung! Gunakan format JPG, PNG, WEBP, GIF, atau SVG.'];
    }

    // Max file size: 5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['status' => false, 'message' => 'Ukuran file terlalu besar! Maksimal 5MB.'];
    }

    $targetDir = BASE_DIR . '/assets/uploads/';
    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0777, true);
    }
    @chmod($targetDir, 0777);

    $filename = time() . '_' . uniqid() . '.' . $extension;
    $targetFile = $targetDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        @chmod($targetFile, 0666);
        return [
            'status'   => true,
            'filename' => $filename
        ];
    }

    return ['status' => false, 'message' => 'Gagal menyimpan file di server. Pastikan folder uploads memiliki izin tulis.'];
}

/**
 * Safely delete an uploaded file from assets/uploads/
 */
function deleteUploadedFile($filename) {
    if (empty($filename)) {
        return false;
    }

    $filename = trim((string)$filename);
    if (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0) {
        return false;
    }

    $protectedFiles = [
        'hero-bg.jpg', 'galeri-1.jpg', 'guru-1.jpg',
        'gallery-1.jpg', 'gallery-2.jpg', 'gallery-3.jpg', 'gallery-4.jpg', 'gallery-5.jpg', 'gallery-6.jpg',
        'teacher-1.jpg', 'teacher-2.jpg', 'teacher-4.jpg',
        'maklumat-pelayanan.png', 'logo-samba.png', 'logo-samba-white.png', 'logo-jsan-white.png'
    ];
    if (in_array($filename, $protectedFiles, true) || in_array(basename($filename), $protectedFiles, true)) {
        return false;
    }

    // Prevent directory traversal
    $cleanPath = ltrim(str_replace(['../', '..\\'], '', $filename), '/\\');
    
    // Check file in specified path (e.g. root or subfolder)
    $fullPath = BASE_DIR . '/assets/uploads/' . $cleanPath;
    if (file_exists($fullPath) && is_file($fullPath)) {
        return @unlink($fullPath);
    }

    // Also check if basename exists in root assets/uploads/
    $basename = basename($cleanPath);
    $rootPath = BASE_DIR . '/assets/uploads/' . $basename;
    if (file_exists($rootPath) && is_file($rootPath)) {
        return @unlink($rootPath);
    }

    return false;
}

// Flash Message helper
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Ensure and fetch all 5 Hero Slides from the database
 */
function getHeroSlides($pdo = null) {
    if (!$pdo) {
        $pdo = getDBConnection();
    }

    // Grab dynamic fallback images from galeri & tentang if available
    $galeriFallback = 'gallery-2.jpg';
    try {
        $gStmt = $pdo->query("SELECT image FROM galeri ORDER BY id DESC LIMIT 1");
        $gRow = $gStmt ? $gStmt->fetch() : null;
        if (!empty($gRow['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $gRow['image'])) {
            $galeriFallback = $gRow['image'];
        } elseif (file_exists(BASE_DIR . '/assets/uploads/galeri-1.jpg')) {
            $galeriFallback = 'galeri-1.jpg';
        }
    } catch (Exception $e) {}

    $tentangFallback = file_exists(BASE_DIR . '/assets/uploads/hero-bg.jpg') ? 'hero-bg.jpg' : 'gallery-1.jpg';
    try {
        $tStmt = $pdo->query("SELECT image FROM tentang WHERE id = 1 LIMIT 1");
        $tRow = $tStmt ? $tStmt->fetch() : null;
        if (!empty($tRow['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $tRow['image'])) {
            $tentangFallback = $tRow['image'];
        }
    } catch (Exception $e) {}

    $defaults = [
        1 => [
            'id' => 1,
            'key' => 'ppdb',
            'label' => 'Slide 1: PPDB',
            'title' => 'Penerimaan Peserta Didik Baru',
            'subtitle' => 'Membina generasi berkarakter unggul, cerdas, dan mandiri melalui pembelajaran kontekstual di alam terbuka.',
            'cta_primary_text' => 'Daftar Sekarang',
            'cta_primary_link' => '#kontak',
            'bg_image' => '',
            'fallback_image' => $tentangFallback
        ],
        2 => [
            'id' => 2,
            'key' => 'program',
            'label' => 'Slide 2: Program',
            'title' => 'Pendidikan Karakter & Eksplorasi Alam',
            'subtitle' => 'Memadukan kurikulum nasional dengan riset sains lingkungan hidup, pembentukan kepemimpinan, dan kecakapan hidup.',
            'cta_primary_text' => 'Jelajahi Program',
            'cta_primary_link' => '#program',
            'bg_image' => '',
            'fallback_image' => file_exists(BASE_DIR . '/assets/uploads/gallery-1.jpg') ? 'gallery-1.jpg' : 'hero-bg.jpg'
        ],
        3 => [
            'id' => 3,
            'key' => 'galeri',
            'label' => 'Slide 3: Galeri',
            'title' => 'Dokumentasi & Keseruan Aktivitas Siswa',
            'subtitle' => 'Potret rekam jejak petualangan, kemah literasi, kreasi seni, dan momen kebersamaan hangat para siswa di alam terbuka.',
            'cta_primary_text' => 'Lihat Galeri Foto',
            'cta_primary_link' => '#galeri',
            'bg_image' => '',
            'fallback_image' => $galeriFallback
        ],
        4 => [
            'id' => 4,
            'key' => 'testimoni',
            'label' => 'Slide 4: Testimoni',
            'title' => 'Kesan & Pengalaman Nyata Belajar',
            'subtitle' => 'Dengarkan cerita dan kebanggaan para siswa, alumni, dan orang tua tentang pengalaman bermakna belajar di alam terbuka.',
            'cta_primary_text' => 'Lihat Testimoni',
            'cta_primary_link' => '#testimoni',
            'bg_image' => '',
            'fallback_image' => file_exists(BASE_DIR . '/assets/uploads/gallery-3.jpg') ? 'gallery-3.jpg' : (file_exists(BASE_DIR . '/assets/uploads/gallery-5.jpg') ? 'gallery-5.jpg' : 'hero-bg.jpg')
        ],
        5 => [
            'id' => 5,
            'key' => 'tentang',
            'label' => 'Slide 5: Tentang Sekolah',
            'title' => 'Mengenal Lebih Dekat SMP Sekolah Alam',
            'subtitle' => 'Pendidikan berbasis alam yang memadukan keunggulan akademik, riset ekologi, dan akhlak mulia.',
            'cta_primary_text' => 'Tentang Kami',
            'cta_primary_link' => '#tentang',
            'bg_image' => '',
            'fallback_image' => $tentangFallback
        ]
    ];

    $dbRows = [];
    try {
        $stmt = $pdo->query("SELECT * FROM hero WHERE id BETWEEN 1 AND 5 ORDER BY id ASC");
        if ($stmt) {
            foreach ($stmt->fetchAll() as $row) {
                $dbRows[(int)$row['id']] = $row;
            }
        }
    } catch (Exception $e) {}

    $slides = [];
    foreach ($defaults as $id => $def) {
        if (isset($dbRows[$id])) {
            $r = $dbRows[$id];
            // Upgrade old seed row 1 if it still has legacy 'ADMIN' CTA text
            if ($id === 1 && ($r['cta_primary_text'] === 'ADMIN' || $r['title'] === 'Pendidikan Berbasis Alam & Karakter Unggul')) {
                try {
                    $u = $pdo->prepare("UPDATE hero SET title = :t, subtitle = :s, cta_primary_text = :ct, cta_primary_link = :cl WHERE id = 1");
                    $u->execute([
                        ':t'  => $def['title'],
                        ':s'  => $def['subtitle'],
                        ':ct' => $def['cta_primary_text'],
                        ':cl' => $def['cta_primary_link']
                    ]);
                    $r['title'] = $def['title'];
                    $r['subtitle'] = $def['subtitle'];
                    $r['cta_primary_text'] = $def['cta_primary_text'];
                    $r['cta_primary_link'] = $def['cta_primary_link'];
                } catch (Exception $e) {}
            }
        } else {
            // Seed missing slide row into DB
            try {
                $ins = $pdo->prepare("INSERT INTO hero (id, title, subtitle, bg_image, cta_primary_text, cta_primary_link, cta_secondary_text, cta_secondary_link) VALUES (:id, :t, :s, :bg, :ct, :cl, '', '')");
                $ins->execute([
                    ':id' => $id,
                    ':t'  => $def['title'],
                    ':s'  => $def['subtitle'],
                    ':bg' => $def['bg_image'],
                    ':ct' => $def['cta_primary_text'],
                    ':cl' => $def['cta_primary_link']
                ]);
            } catch (Exception $e) {}
            $r = $def;
        }

        $bgFile = !empty($r['bg_image']) ? $r['bg_image'] : '';
        if (!empty($bgFile) && file_exists(BASE_DIR . '/assets/uploads/' . $bgFile)) {
            $imgUrl = UPLOAD_URL . htmlspecialchars($bgFile);
        } else {
            $imgUrl = UPLOAD_URL . htmlspecialchars($def['fallback_image']);
        }

        $slides[$id] = [
            'id'          => $id,
            'key'         => $def['key'],
            'label'       => $def['label'],
            'title'       => !empty($r['title']) ? $r['title'] : $def['title'],
            'description' => !empty($r['subtitle']) ? $r['subtitle'] : $def['subtitle'],
            'btn_text'    => !empty($r['cta_primary_text']) ? $r['cta_primary_text'] : $def['cta_primary_text'],
            'btn_link'    => !empty($r['cta_primary_link']) ? $r['cta_primary_link'] : $def['cta_primary_link'],
            'bg_image'    => $bgFile,
            'image'       => $imgUrl
        ];
    }

    return $slides;
}
