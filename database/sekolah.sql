-- ==========================================
-- Database Schema & Initial Data for SMP Sekolah Alam
-- Compatible with MySQL / MariaDB (PHP 8 PDO)
-- ==========================================

CREATE DATABASE IF NOT EXISTS `sekolah_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sekolah_db`;

-- ------------------------------------------
-- 1. Table: admins
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `fullname` VARCHAR(100) NOT NULL,
  `role` VARCHAR(20) DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password for default admin (username: admin, password: admin123)
-- Hash generated using PHP password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `admins` (`id`, `username`, `password`, `fullname`, `role`) VALUES
(1, 'admin', '$2y$10$8eChBFlGP3djtALElGvVqObD1OQhsJaF87XLlLS47eVQdpDpE7QdS', 'Administrator Utama', 'admin')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- ------------------------------------------
-- 2. Table: settings
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `school_name` VARCHAR(150) NOT NULL,
  `tagline` VARCHAR(255) DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `address` TEXT NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `facebook` VARCHAR(255) DEFAULT '#',
  `instagram` VARCHAR(255) DEFAULT '#',
  `youtube` VARCHAR(255) DEFAULT '#',
  `map_iframe` TEXT DEFAULT NULL,
  `popup_enabled` TINYINT(1) DEFAULT 1,
  `popup_image` VARCHAR(255) DEFAULT 'maklumat-pelayanan.png',
  `popup_title` VARCHAR(255) DEFAULT 'Maklumat Pelayanan',
  `gmaps_url` VARCHAR(255) DEFAULT 'https://maps.app.goo.gl/JGkPs29u52B4u3gv5',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`id`, `school_name`, `tagline`, `logo`, `address`, `phone`, `email`, `facebook`, `instagram`, `youtube`, `map_iframe`, `popup_enabled`, `popup_image`, `popup_title`, `gmaps_url`) VALUES
(1, 'SMP Sekolah Alam Balikpapan', 'Menumbuhkan Generasi Berkarakter, Cerdas, dan Peduli Lingkungan', 'logo-samba.png', 'Jl. Syarifuddin Yoes, Sepinggan, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur', '+62 812-3456-7890', 'info@sekolahalambalikpapan.sch.id', 'https://facebook.com', 'https://instagram.com', 'https://youtube.com', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.895057018318!2d116.8848217!3d-1.2304446!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df1460972ffe0ab%3A0x286d8486ae16c594!2sSekolah%20Alam%20Balikpapan!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>', 1, 'maklumat-pelayanan.png', 'Maklumat Pelayanan', 'https://maps.app.goo.gl/JGkPs29u52B4u3gv5')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ------------------------------------------
-- 3. Table: hero
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `hero` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` TEXT NOT NULL,
  `bg_image` VARCHAR(255) DEFAULT NULL,
  `cta_primary_text` VARCHAR(50) DEFAULT 'Daftar Sekarang',
  `cta_primary_link` VARCHAR(255) DEFAULT '#kontak',
  `cta_secondary_text` VARCHAR(50) DEFAULT '',
  `cta_secondary_link` VARCHAR(255) DEFAULT '',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `hero` (`id`, `title`, `subtitle`, `bg_image`, `cta_primary_text`, `cta_primary_link`, `cta_secondary_text`, `cta_secondary_link`) VALUES
(1, 'Penerimaan Peserta Didik Baru', 'Membina generasi berkarakter unggul, cerdas, dan mandiri melalui pembelajaran kontekstual di alam terbuka.', 'hero-bg.jpg', 'Daftar Sekarang', '#kontak', '', ''),
(2, 'Pendidikan Karakter & Eksplorasi Alam', 'Memadukan kurikulum nasional dengan riset sains lingkungan hidup, pembentukan kepemimpinan, dan kecakapan hidup.', 'gallery-1.jpg', 'Jelajahi Program', '#program', '', ''),
(3, 'Dokumentasi & Keseruan Aktivitas Siswa', 'Potret rekam jejak petualangan, kemah literasi, kreasi seni, dan momen kebersamaan hangat para siswa di alam terbuka.', 'gallery-2.jpg', 'Lihat Galeri Foto', '#galeri', '', ''),
(4, 'Kesan & Pengalaman Nyata Belajar', 'Dengarkan cerita dan kebanggaan para siswa, alumni, dan orang tua tentang pengalaman bermakna belajar di alam terbuka.', 'gallery-3.jpg', 'Lihat Testimoni', '#testimoni', '', ''),
(5, 'Mengenal Lebih Dekat SMP Sekolah Alam', 'Pendidikan berbasis alam yang memadukan keunggulan akademik, riset ekologi, dan akhlak mulia.', 'hero-bg.jpg', 'Tentang Kami', '#tentang', '', '')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ------------------------------------------
-- 4. Table: tentang
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `tentang` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `description` TEXT NOT NULL,
  `vision` TEXT NOT NULL,
  `mission` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tentang` (`id`, `description`, `vision`, `mission`, `image`) VALUES
(1, 'SMP Sekolah Alam adalah lembaga pendidikan menengah pertama yang mengusung konsep pembelajaran experiential learning berbasis lingkungan hidup. Di sini, ruang kelas tidak memiliki dinding pembatas, alam adalah laboratorium hidup tempat siswa mengeksplorasi ilmu sains, sosial, matematika, dan seni secara holistik.', 'Menjadi pusat pendidikan berwawasan lingkungan terdepan di Indonesia yang mencetak pemimpin berkarakter, inovatif, dan berdaya saing global.', '1. Menyelenggarakan pembelajaran berbasis proyek dan eksplorasi alam yang menyenangkan.\n2. Membentuk akhlak mulia dan kepemimpinan melalui program pembiasaan harian.\n3. Mengintegrasikan teknologi digital secara bijak dalam pembelajaran berwawasan hijau.\n4. Membangun kolaborasi aktif antara siswa, guru, orang tua, dan masyarakat.', 'hero-bg.jpg')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ------------------------------------------
-- 5. Table: program
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `program` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `icon` VARCHAR(100) NOT NULL,
  `order_num` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `program` (`id`, `title`, `description`, `icon`, `order_num`) VALUES
(1, 'Kurikulum Nasional', 'Penerapan Kurikulum Merdeka yang disesuaikan secara dinamis dengan metode eksplorasi interaktif.', 'book-open', 1),
(2, 'Pembelajaran Digital', 'Pemanfaatan perangkat digital dan platform e-learning untuk riset serta pengolahan data hasil penelitian lapangan.', 'laptop', 2),
(3, 'Outdoor Learning', 'Kegiatan belajar terbuka di alam terbuka seperti ekspedisi ilmiah, observasi kehati, dan farming.', 'sun', 3),
(4, 'Character Building', 'Penanaman jiwa kepemimpinan, kemandirian, empati sosial, dan ketahanan mental melalui outbound rutin.', 'compass', 4),
(5, 'Extracurricular', 'Beragam minat bakat seperti panahan, seni tari daerah, jurnalistik alam, pramuka, dan robotika sederhana.', 'award', 5),
(6, 'Digital Literacy', 'Edukasi etika berinternet, pemrograman dasar, serta pembuatan konten kreatif berbasis kepedulian lingkungan.', 'code', 6);

-- ------------------------------------------
-- 6. Table: galeri
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `galeri` (`id`, `title`, `category`, `image`) VALUES
(1, 'Praktikum Sains di Kebun Organik', 'Kegiatan', 'gallery-1.jpg'),
(2, 'Kemah Literasi & Ekspedisi Alam', 'Outbound', 'gallery-2.jpg'),
(3, 'Panen Bersama Hasil Hidroponik', 'Lingkungan', 'gallery-3.jpg'),
(4, 'Presentasi Projek Teknologi Hijau', 'Prestasi', 'gallery-4.jpg'),
(5, 'Pelatihan Kepemimpinan di Alam', 'Outbound', 'gallery-5.jpg'),
(6, 'Pameran Seni & Budaya Daur Ulang', 'Kegiatan', 'gallery-6.jpg');

-- ------------------------------------------
-- 7. Table: testimoni
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `testimoni` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `role` VARCHAR(100) NOT NULL,
  `content` TEXT NOT NULL,
  `rating` INT DEFAULT 5,
  `photo` VARCHAR(255) DEFAULT NULL,
  `order_num` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimoni` (`id`, `name`, `role`, `content`, `rating`, `photo`, `order_num`) VALUES
(1, 'Bambang Sudiro', 'Orang Tua Siswa (Kelas 8)', 'SMP Sekolah Alam benar-benar mengubah cara belajar anak saya. Dari yang awalnya pasif, sekarang menjadi sangat kritis, mandiri, dan peduli terhadap lingkungan sekitar. Fasilitas dan mentor-mentornya sangat luar biasa!', 5, 'teacher-1.jpg', 1),
(2, 'Anindya Putri, S.Farm.', 'Alumni Angkatan 2021', 'Belajar di SMP Sekolah Alam memberikan pondasi kepemimpinan dan riset yang sangat kuat. Pengalaman eksplorasi alam dan penelitian sains langsung di lapangan sangat membekas dan membantu saya berprestasi di tingkat SMA dan perguruan tinggi.', 5, 'teacher-2.jpg', 2),
(3, 'Drs. Hendra Gunawan', 'Wali Murid Siswa (Kelas 7)', 'Pendekatan experiential learning di sekolah ini membuat anak-anak mencintai proses belajar tanpa merasa tertekan. Karakter dan akhlak anak dibentuk dengan keteladanan yang nyata dari para pengajar.', 5, 'teacher-4.jpg', 3),
(4, 'Fathir Ahmad Rabbani', 'Siswa Kelas 9 (Ketua OSIS)', 'Sekolah di sini seru banget! Kami tidak hanya belajar teori di kelas, tapi langsung praktik proyek alam, outbound kepemimpinan, dan riset sains mandiri. Suasana belajarnya asri dan menyenangkan.', 5, 'guru-1.jpg', 4);

-- ------------------------------------------
-- 10. Table: faq
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `order_num` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `faq` (`id`, `question`, `answer`, `order_num`) VALUES
(1, 'Apa keunggulan utama SMP Sekolah Alam dibanding sekolah konvensional?', 'SMP Sekolah Alam menerapkan metode pembelajaran Experiential Learning yang memadukan Kurikulum Nasional dengan kurikulum alam, akhlak, dan kepemimpinan. Siswa tidak hanya menghafal, tetapi mempraktikkan langsung dalam riset lapangan.', 1),
(2, 'Bagaimana proses pendaftaran siswa baru (PPDB)?', 'Pendaftaran dilakukan secara online melalui website ini atau langsung datang ke kampus. Alur seleksi meliputi wawancara orang tua, observasi bakat minat siswa, dan asesmen kesiapan belajar.', 2),
(3, 'Apakah kelulusan SMP Sekolah Alam diakui secara resmi?', 'Ya, SMP Sekolah Alam terakreditasi A secara resmi di bawah naungan Kemendikbudristek dan lulusan menerima ijazah nasional yang diakui untuk melanjutkan ke SMA/SMK mana pun.', 3),
(4, 'Apakah ada program beasiswa?', 'Kami menyediakan program beasiswa berprestasi di bidang akademik, sains lingkungan, seni, serta beasiswa kepedulian sosial bagi siswa kurang mampu.', 4);

-- ------------------------------------------
-- 9. Table: activity_logs
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_name` VARCHAR(100) NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `module` VARCHAR(100) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'Success',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `activity_logs` (`id`, `user_name`, `action`, `module`, `status`) VALUES
(1, 'admin', 'Inisialisasi Sistem', 'Database', 'Success'),
(2, 'admin', 'Login Admin', 'Authentication', 'Success');

-- ------------------------------------------
-- 13. Table: nav_clicks (Indikator Klik Navigasi Header)
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `nav_clicks` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `section_id` VARCHAR(50) NOT NULL UNIQUE,
  `section_title` VARCHAR(100) NOT NULL,
  `nav_icon` VARCHAR(50) DEFAULT 'bi-link-45deg',
  `click_count` INT NOT NULL DEFAULT 0,
  `last_clicked_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `nav_clicks` (`section_id`, `section_title`, `nav_icon`, `click_count`, `last_clicked_at`) VALUES
('tentang', 'Tentang Sekolah', 'bi-info-circle-fill', 14, NOW() - INTERVAL 1 HOUR),
('program', 'Program Unggulan', 'bi-book-fill', 38, NOW() - INTERVAL 12 MINUTE),
('galeri', 'Galeri Foto', 'bi-images', 19, NOW() - INTERVAL 45 MINUTE),
('testimoni', 'Testimoni', 'bi-chat-quote-fill', 16, NOW() - INTERVAL 50 MINUTE),
('faq', 'FAQ Pertanyaan', 'bi-question-circle-fill', 11, NOW() - INTERVAL 2 HOUR),
('kontak', 'Informasi Kontak', 'bi-geo-alt-fill', 22, NOW() - INTERVAL 30 MINUTE)
ON DUPLICATE KEY UPDATE `section_title` = VALUES(`section_title`);

-- ------------------------------------------
-- 14. Table: nav_click_logs
-- ------------------------------------------
CREATE TABLE IF NOT EXISTS `nav_click_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `section_id` VARCHAR(50) NOT NULL,
  `ip_address` VARCHAR(50) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `clicked_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

