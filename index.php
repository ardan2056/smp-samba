<?php
/**
 * Public Single Page Website
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDBConnection();
$settings = getSettings();
$flash = getFlash();


// Fetch DB Sections Data
// 1. Tentang
$tentangStmt = $pdo->query("SELECT * FROM tentang WHERE id = 1 LIMIT 1");
$tentang = $tentangStmt->fetch() ?: [
  'description' => 'SMP Sekolah Alam adalah lembaga pendidikan yang mengusung konsep pembelajaran experiential learning berbasis lingkungan hidup.',
  'vision' => 'Menjadi pusat pendidikan berwawasan lingkungan terdepan di Indonesia.',
  'mission' => "1. Pembelajaran berbasis proyek di alam.\n2. Pembentukan kepemimpinan dan karakter.\n3. Integrasi teknologi digital berwawasan hijau.",
  'image' => 'hero-bg.jpg'
];

// 2. Program
$programStmt = $pdo->query("SELECT * FROM program ORDER BY order_num ASC, id ASC");
$programs = $programStmt->fetchAll();

// 3. Galeri
$galeriStmt = $pdo->query("SELECT * FROM galeri ORDER BY id DESC LIMIT 12");
$galeriList = $galeriStmt->fetchAll();

// 4. Testimoni
$testimoniStmt = $pdo->query("SELECT * FROM testimoni ORDER BY order_num ASC, id ASC");
$testimoniList = $testimoniStmt ? $testimoniStmt->fetchAll() : [];

// 5. FAQ
$faqStmt = $pdo->query("SELECT * FROM faq ORDER BY order_num ASC, id ASC");
$faqList = $faqStmt->fetchAll();

// 6. Hero Slides (5 Slides Dynamic from DB)
$heroSlides = array_values(getHeroSlides($pdo));

// Include Public Header
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" id="home">
  <!-- Hero Background Slider Slides (Full-Bleed, Crisp & Vivid) -->
  <div class="hero-bg-slider" id="heroBgSlider">
    <?php foreach ($heroSlides as $index => $slide): ?>
      <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= $slide['image'] ?>');"
        data-slide-index="<?= $index ?>">
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Seamless Cinematic Gradient Overlay -->
  <div class="hero-overlay"></div>

  <!-- Clean Centered Hero Content -->
  <div class="container hero-container">
    <div class="hero-main-content">
      <div class="hero-content-slider" id="heroContentSlider">
        <?php foreach ($heroSlides as $index => $slide): ?>
          <div class="hero-content-slide <?= $index === 0 ? 'active' : '' ?>" data-slide-index="<?= $index ?>">
            <h1 class="hero-title"><?= htmlspecialchars($slide['title']) ?></h1>
            <p class="hero-description"><?= htmlspecialchars($slide['description']) ?></p>
            <div class="hero-buttons">
              <a href="<?= htmlspecialchars($slide['btn_link']) ?>" class="btn hero-btn-main">
                <span><?= htmlspecialchars($slide['btn_text']) ?></span>
                <i class="bi bi-arrow-right-short" style="font-size: 1.5rem; line-height: 1;"></i>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Hero Navigation Arrows -->
  <button type="button" class="hero-arrow hero-arrow-prev" id="heroPrev" aria-label="Slide Sebelumnya">
    <i class="bi bi-chevron-left"></i>
  </button>
  <button type="button" class="hero-arrow hero-arrow-next" id="heroNext" aria-label="Slide Berikutnya">
    <i class="bi bi-chevron-right"></i>
  </button>
</section>

<!-- Tentang Section -->
<section class="section" id="tentang">
  <div class="container">
    <div class="tentang-grid">
      <div class="tentang-image-wrap">
        <img
          src="<?= !empty($tentang['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $tentang['image']) ? UPLOAD_URL . htmlspecialchars($tentang['image']) : UPLOAD_URL . 'hero-bg.jpg' ?>"
          alt="Sekolah Alam" class="tentang-img">
      </div>

      <div class="tentang-content">
        <span class="section-badge">Mengenal Kami</span>
        <h2 class="tentang-title">Pendidikan Berbasis Pengalaman Langsung di Alam</h2>
        <p class="tentang-desc"><?= nl2br(htmlspecialchars($tentang['description'])) ?></p>

        <div class="vision-mission-clean">
          <div class="vm-tabs">
            <button class="tab-btn active" data-tab="visi">Visi Sekolah</button>
            <button class="tab-btn" data-tab="misi">Misi Utama</button>
          </div>

          <div class="tab-content">
            <div class="tab-pane active" id="visi">
              <p><?= nl2br(htmlspecialchars($tentang['vision'])) ?></p>
            </div>
            <div class="tab-pane" id="misi">
              <p><?= nl2br(htmlspecialchars($tentang['mission'])) ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Program Unggulan Section -->
<section class="section section-bg" id="program">
  <div class="container">
    <div class="section-title-wrap">
      <span class="section-badge">Fokus Pendidikan</span>
      <h2 class="section-title">Program Unggulan Sekolah</h2>
      <p class="section-subtitle">Kami memfasilitasi setiap potensi siswa melalui program akademik dan pengasuhan
        karakter berwawasan alam.</p>
    </div>

    <div class="slider-wrapper">
      <button class="scroll-nav-btn prev-btn" id="programPrev" aria-label="Scroll Kiri"><i
          class="bi bi-chevron-left"></i></button>
      <div class="program-grid" id="programGrid">
        <?php if (!empty($programs)): ?>
          <?php foreach ($programs as $prog): ?>
            <div class="program-card">
              <div class="program-icon">
                <i class="bi bi-<?= htmlspecialchars($prog['icon'] ?: 'bookmark-star') ?>"></i>
              </div>
              <h4><?= htmlspecialchars($prog['title']) ?></h4>
              <p><?= htmlspecialchars($prog['description']) ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="program-card">
            <div class="program-icon"><i class="bi bi-tree"></i></div>
            <h4>Leadership &amp; Outbound</h4>
            <p>Melatih kepemimpinan, kerja sama tim, dan kemandirian melalui kegiatan petualangan di alam terbuka.</p>
          </div>
          <div class="program-card">
            <div class="program-icon"><i class="bi bi-flower1"></i></div>
            <h4>Green Research &amp; Bio-Science</h4>
            <p>Riset sains lingkungan, konservasi tanaman, dan praktik pertanian organik berkelanjutan.</p>
          </div>
          <div class="program-card">
            <div class="program-icon"><i class="bi bi-laptop"></i></div>
            <h4>Digital Eco-Innovator</h4>
            <p>Integrasi teknologi digital untuk solusi masalah lingkungan hidup dan pembuatan karya inovasi siswa.</p>
          </div>
        <?php endif; ?>
      </div>
      <button class="scroll-nav-btn next-btn" id="programNext" aria-label="Scroll Kanan"><i
          class="bi bi-chevron-right"></i></button>
    </div>
  </div>
</section>

<!-- Galeri Section -->
<section class="section" id="galeri">
  <div class="container">
    <div class="section-title-wrap">
      <span class="section-badge">Dokumentasi</span>
      <h2 class="section-title">Galeri Kegiatan Siswa</h2>
      <p class="section-subtitle">Potret momen belajar, berpetualang, dan berkreasi bersama di SMP Sekolah Alam.</p>
    </div>

    <div class="galeri-filter">
      <button class="filter-btn active" data-filter="all">Semua</button>
      <button class="filter-btn" data-filter="Kegiatan">Kegiatan</button>
      <button class="filter-btn" data-filter="Outbound">Outbound</button>
      <button class="filter-btn" data-filter="Lingkungan">Lingkungan</button>
      <button class="filter-btn" data-filter="Prestasi">Prestasi</button>
    </div>

    <div class="slider-wrapper">
      <button class="scroll-nav-btn prev-btn" id="galeriPrev" aria-label="Scroll Kiri"><i
          class="bi bi-chevron-left"></i></button>
      <div class="galeri-masonry" id="galeriGrid">
        <?php if (!empty($galeriList)): ?>
          <?php foreach ($galeriList as $g): ?>
            <div class="galeri-item" data-category="<?= htmlspecialchars($g['category']) ?>">
              <img
                src="<?= !empty($g['image']) && file_exists(BASE_DIR . '/assets/uploads/' . $g['image']) ? UPLOAD_URL . htmlspecialchars($g['image']) : UPLOAD_URL . 'galeri-1.jpg' ?>"
                alt="<?= htmlspecialchars($g['title']) ?>">
              <div class="galeri-overlay">
                <span><i class="bi bi-tag-fill"></i> <?= htmlspecialchars($g['category']) ?></span>
                <h5><?= htmlspecialchars($g['title']) ?></h5>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="galeri-item" data-category="Kegiatan">
            <img src="<?= UPLOAD_URL . 'galeri-1.jpg' ?>" alt="Praktikum Sains">
            <div class="galeri-overlay">
              <span>Kegiatan</span>
              <h5>Praktikum Sains di Kebun Organik</h5>
            </div>
          </div>
          <div class="galeri-item" data-category="Prestasi">
            <img src="<?= UPLOAD_URL . 'gallery-4.jpg' ?>" alt="Presentasi Projek Teknologi Hijau">
            <div class="galeri-overlay">
              <span>Prestasi</span>
              <h5>Presentasi Projek Teknologi Hijau</h5>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <button class="scroll-nav-btn next-btn" id="galeriNext" aria-label="Scroll Kanan"><i
          class="bi bi-chevron-right"></i></button>
    </div>
  </div>
</section>

<!-- Testimoni Section -->
<section class="section section-bg" id="testimoni">
  <div class="container">
    <div class="section-title-wrap">
      <span class="section-badge"><i class="bi bi-chat-quote-fill"></i> Kesan &amp; Pengalaman</span>
      <h2 class="section-title">Testimoni Siswa &amp; Orang Tua</h2>
      <p class="section-subtitle">Cerita inspiratif dan ulasan nyata mengenai proses tumbuh kembang berkarakter di SMP
        Sekolah Alam.</p>
    </div>

    <div class="slider-wrapper">
      <button class="scroll-nav-btn prev-btn" id="testimoniPrev" aria-label="Scroll Kiri"><i
          class="bi bi-chevron-left"></i></button>
      <div class="testimoni-grid" id="testimoniGrid">
        <?php if (!empty($testimoniList)): ?>
          <?php foreach ($testimoniList as $testi): ?>
            <div class="testimoni-card">
              <div class="testimoni-quote-icon">
                <i class="bi bi-quote"></i>
              </div>
              <p class="testimoni-text">&ldquo;<?= htmlspecialchars($testi['content']) ?>&rdquo;</p>

              <div class="testimoni-author">
                <div class="testimoni-avatar">
                  <?php
                  $photoSrc = UPLOAD_URL . 'guru-1.jpg';
                  if (!empty($testi['photo'])) {
                    if (strpos($testi['photo'], 'http') === 0) {
                      $photoSrc = htmlspecialchars($testi['photo']);
                    } elseif (file_exists(BASE_DIR . '/assets/uploads/' . $testi['photo'])) {
                      $photoSrc = UPLOAD_URL . htmlspecialchars($testi['photo']);
                    }
                  }
                  ?>
                  <img src="<?= $photoSrc ?>" alt="<?= htmlspecialchars($testi['name']) ?>">
                </div>
                <div class="testimoni-meta">
                  <h4 class="testimoni-name"><?= htmlspecialchars($testi['name']) ?></h4>
                  <div class="testimoni-role"><?= htmlspecialchars($testi['role']) ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="testimoni-card">
            <div class="testimoni-quote-icon"><i class="bi bi-quote"></i></div>
            <p class="testimoni-text">&ldquo;Sekolah yang luar biasa dalam mendidik karakter dan kemandirian anak. Metode
              belajarnya sangat interaktif dan menyenangkan!&rdquo;</p>
            <div class="testimoni-author">
              <div class="testimoni-avatar">
                <img src="<?= UPLOAD_URL . 'guru-1.jpg' ?>" alt="Bambang Sudiro">
              </div>
              <div class="testimoni-meta">
                <h4 class="testimoni-name">Bambang Sudiro</h4>
                <div class="testimoni-role">Orang Tua Siswa (Kelas 8)</div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <button class="scroll-nav-btn next-btn" id="testimoniNext" aria-label="Scroll Kanan"><i
          class="bi bi-chevron-right"></i></button>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section" id="faq">
  <div class="container">
    <div class="section-title-wrap">
      <span class="section-badge">FAQ</span>
      <h2 class="section-title">Pertanyaan Sering Diajukan</h2>
      <p class="section-subtitle">Temukan jawaban atas pertanyaan umum seputar SMP Sekolah Alam.</p>
    </div>

    <div class="faq-accordion">
      <?php if (!empty($faqList)): ?>
        <?php foreach ($faqList as $idx => $f): ?>
          <div class="faq-item <?= $idx === 0 ? 'active' : '' ?>">
            <button class="faq-header">
              <span><?= htmlspecialchars($f['question']) ?></span>
              <i class="bi bi-chevron-down faq-icon"></i>
            </button>
            <div class="faq-body">
              <p><?= nl2br(htmlspecialchars($f['answer'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="faq-item active">
          <button class="faq-header">
            <span>Apa keunggulan utama SMP Sekolah Alam?</span>
            <i class="bi bi-chevron-down faq-icon"></i>
          </button>
          <div class="faq-body">
            <p>Penerapan experiential learning berbasis alam yang memadukan akademik nasional dengan kepemimpinan dan
              akhlak.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Kontak Section -->
<section class="section section-bg" id="kontak">
  <div class="container">
    <div class="section-title-wrap">
      <span class="section-badge">Hubungi &amp; Kunjungi Kami</span>
      <h2 class="section-title">Informasi Kontak &amp; Lokasi Kampus</h2>
      <p class="section-subtitle">Kami siap membantu dan melayani konsultasi pendaftaran, kunjungan sekolah, maupun
        informasi program SMP Sekolah Alam.</p>
    </div>

    <!-- Contact Cards Slider Wrapper -->
    <div class="slider-wrapper">
      <button class="scroll-nav-btn prev-btn" id="kontakPrev" aria-label="Scroll Kiri"><i
          class="bi bi-chevron-left"></i></button>
      <div class="kontak-cards-wrapper" id="kontakGrid">
        <!-- WhatsApp & Telepon Card -->
        <div class="contact-card">
          <div>
            <div class="contact-card-header">
              <div class="contact-card-icon wa">
                <i class="bi bi-whatsapp"></i>
              </div>
              <h4 class="contact-card-title">Layanan Telepon &amp; WA</h4>
            </div>
            <div class="contact-card-body" style="margin-bottom: 0;">
              <p>Konsultasi cepat via WhatsApp atau telepon langsung dengan tim PPDB &amp; Sekretariat sekolah.</p>
              <p style="font-weight: 700; color: var(--dark); font-size: 1.1rem; margin-bottom: 0;">
                <i class="bi bi-telephone-fill" style="color: var(--primary); margin-right: 6px;"></i>
                <?= htmlspecialchars($settings['phone']) ?>
              </p>
            </div>
          </div>
        </div>

        <!-- Email Card -->
        <div class="contact-card">
          <div>
            <div class="contact-card-header">
              <div class="contact-card-icon email">
                <i class="bi bi-envelope-at-fill"></i>
              </div>
              <h4 class="contact-card-title">Email Resmi</h4>
            </div>
            <div class="contact-card-body" style="margin-bottom: 0;">
              <p>Untuk surat resmi, kerjasama, proposal, atau pertanyaan formal seputar administrasi sekolah.</p>
              <p
                style="font-weight: 700; color: var(--dark); font-size: 1.05rem; margin-bottom: 0; word-break: break-all;">
                <i class="bi bi-envelope-fill" style="color: var(--secondary); margin-right: 6px;"></i>
                <?= htmlspecialchars($settings['email']) ?>
              </p>
            </div>
          </div>
        </div>

        <!-- Jam Operasional Card -->
        <div class="contact-card">
          <div>
            <div class="contact-card-header">
              <div class="contact-card-icon hours">
                <i class="bi bi-clock-history"></i>
              </div>
              <h4 class="contact-card-title">Jam Operasional</h4>
            </div>
            <div class="contact-card-body">
              <table class="hours-table">
                <tr>
                  <td><strong>Senin – Jumat</strong></td>
                  <td style="text-align: right;">07:30 – 15:30 WIB</td>
                </tr>
                <tr>
                  <td><strong>Sabtu</strong></td>
                  <td style="text-align: right;">08:00 – 12:00 WIB</td>
                </tr>
                <tr>
                  <td><strong>Minggu &amp; Libur</strong></td>
                  <td style="text-align: right; color: #E53935; font-weight: 600;">Tutup</td>
                </tr>
              </table>
            </div>
          </div>
          <div class="contact-actions">
            <span style="font-size: 0.85rem; color: var(--text-muted);">* Layanan PPDB buka sesuai jam kantor</span>
          </div>
        </div>

        <!-- Media Sosial Card -->
        <div class="contact-card">
          <div>
            <div class="contact-card-header">
              <div class="contact-card-icon social">
                <i class="bi bi-share-fill"></i>
              </div>
              <h4 class="contact-card-title">Media Sosial</h4>
            </div>
            <div class="contact-card-body">
              <p>Ikuti perkembangan kegiatan, prestasi, dan dokumentasi belajar siswa melalui kanal resmi kami.</p>
            </div>
          </div>
          <div class="contact-actions">
            <?php if (!empty($settings['instagram'])): ?>
              <a href="<?= htmlspecialchars($settings['instagram']) ?>" target="_blank"
                class="btn btn-sm btn-outline-primary"><i class="bi bi-instagram"></i> Instagram</a>
            <?php endif; ?>
            <?php if (!empty($settings['facebook'])): ?>
              <a href="<?= htmlspecialchars($settings['facebook']) ?>" target="_blank"
                class="btn btn-sm btn-outline-primary"><i class="bi bi-facebook"></i> Facebook</a>
            <?php endif; ?>
            <?php if (!empty($settings['youtube'])): ?>
              <a href="<?= htmlspecialchars($settings['youtube']) ?>" target="_blank"
                class="btn btn-sm btn-outline-primary"><i class="bi bi-youtube"></i> YouTube</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <button class="scroll-nav-btn next-btn" id="kontakNext" aria-label="Scroll Kanan"><i
          class="bi bi-chevron-right"></i></button>
    </div>

    <!-- Peta Lokasi Container -->
    <div class="map-wrapper" id="peta-lokasi">
      <div class="map-header">
        <h3><i class="bi bi-map-fill" style="color: var(--primary);"></i> Peta Lokasi
          <?= htmlspecialchars($settings['school_name'] ?? 'SMP Sekolah Alam') ?>
        </h3>
        <a href="<?= htmlspecialchars($settings['gmaps_url'] ?: 'https://maps.app.goo.gl/JGkPs29u52B4u3gv5') ?>"
          target="_blank" class="btn btn-sm btn-primary">
          <i class="bi bi-box-arrow-up-right"></i> Buka di Google Maps
        </a>
      </div>
      <div class="map-frame-box">
        <?= getMapIframe($settings) ?>
      </div>
    </div>

    <!-- PPDB Callout Banner -->
    <div class="contact-cta-box">
      <div class="contact-cta-content">
        <h3>Butuh Informasi Pendaftaran Siswa Baru (PPDB)?</h3>
        <p>Tim Panitia PPDB SMP Sekolah Alam siap melayani konsultasi pendaftaran, jadwal seleksi, rincian biaya, dan
          survei lingkungan sekolah.</p>
      </div>
      <?php
      $cleanPhone = preg_replace('/[^0-9]/', '', $settings['phone']);
      if (substr($cleanPhone, 0, 1) === '0') {
        $cleanPhone = '62' . substr($cleanPhone, 1);
      }
      ?>
      <a href="https://wa.me/<?= $cleanPhone ?>?text=Halo%20Panitia%20PPDB%20SMP%20Sekolah%20Alam,%20saya%20ingin%20konsultasi%20pendaftaran%20siswa%20baru."
        target="_blank" class="btn btn-whatsapp btn-cta">
        <i class="bi bi-whatsapp"></i> Konsultasi PPDB Sekarang
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>