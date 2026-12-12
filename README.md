# SMP Sekolah Alam - School Website & CMS Admin Dashboard

Production-ready web application for **SMP Sekolah Alam**, featuring a modern single-page public website and an Admin Content Management System (CMS) Dashboard built with native PHP 8 and MySQL (Zero external frameworks).

---

## 🌟 Key Features

### 1. Public Website (Single Page Website)
- **Nature & Modern Theme**: Primary `#2E7D32` (Green), Secondary `#1976D2` (Blue), soft gray section backgrounds, Poppins typography, rounded corners (12px-16px), soft shadows, and CSS animations.
- **Sticky Glassmorphism Navbar**: Logo, navigation links, and "Daftar Sekarang" CTA button. Responsive mobile menu drawer.
- **Hero Section**: Full screen banner, nature background, headline, description, and dual action CTAs.
- **Tentang Section**: 2-column layout with school photo, interactive Vision & Mission tabs.
- **Program Unggulan**: Modern cards featuring 6 core programs (Kurikulum Nasional, Pembelajaran Digital, Outdoor Learning, Character Building, Extracurricular, Digital Literacy).
- **Fasilitas**: Grid cards showcasing Smart Classroom, Computer Lab, Science Lab, Library, Green Garden, and Sports Area.
- **Galeri Foto**: Masonry photo gallery with category filter tabs and interactive Lightbox preview modal.
- **Prestasi**: Timeline display with icons, years, titles, and descriptions.
- **Guru & Pengajar**: Profile cards with subject details and social media links.
- **FAQ Accordion**: Interactive question-and-answer toggle accordion.
- **Kontak & PPDB Form**: Direct contact form saving messages directly into MySQL database with instant user feedback + campus info & embedded Google Maps.
- **Footer**: Branding, quick navigation links, contact details, copyright notice.

---

### 2. Admin CMS Dashboard
- **PHP Session Authentication**: Login (`/admin/login.php`), Logout (`/admin/logout.php`), session protection guard on all admin pages.
- **Password Security**: Native PHP `password_hash()` (Bcrypt).
- **Prepared Statements**: PDO Prepared Statements preventing SQL injection.
- **Dashboard Overview**: Statistical metric cards, quick statistics, recent activity log, and unread contact messages inbox.
- **Full CRUD Modules**:
  - **Hero Banner**: Update titles, CTAs, and background images.
  - **Tentang**: Edit school profile, vision, mission, and photo.
  - **Program**: Create, read, edit, delete programs.
  - **Fasilitas**: Manage facility cards with image uploads.
  - **Galeri**: Upload photos with category assignment, image preview, edit, delete.
  - **Prestasi**: Manage achievement timeline items.
  - **Guru**: Add/edit teachers with photo upload and social media handles.
  - **FAQ**: Create/edit accordion Q&A pairs.
  - **Kontak Inbox**: View incoming contact messages, toggle read/unread status, and delete.
  - **Monitoring (Activity Log)**: System audit trail recording User, Action, Module, Date, Time, and Status with search & pagination.
  - **Settings**: Editable school name, logo upload, address, contact info, social links, and Google Maps iframe embed.
- **CMS UX Controls**:
  - Client-side real-time table search.
  - Pagination on data tables.
  - Image upload live preview.
  - Modal confirmation prior to record deletion.

---

## 📁 Project Structure

```
SMP SAMBA/
│
├── index.php                 # Public single-page website
│
├── assets/
│   ├── css/
│   │   ├── style.css         # Public website stylesheet
│   │   └── admin.css         # Admin CMS dashboard stylesheet
│   ├── js/
│   │   ├── main.js           # Public JS (Navbar, Lightbox, Tabs, FAQ, Scroll)
│   │   └── admin.js          # Admin JS (Image preview, Modal confirm, Search)
│   ├── images/               # Default vector icons & SVG logo
│   └── uploads/              # Upload directory for CMS images
│
├── includes/
│   ├── config.php            # App constants, DB config, session setup
│   ├── database.php          # Singleton PDO connection & auto-installer
│   ├── auth.php              # Session authentication & CSRF helpers
│   ├── functions.php         # Input sanitization, upload helper, activity logger
│   ├── header.php            # Public navbar & header component
│   └── footer.php            # Public footer component
│
├── admin/
│   ├── login.php             # Admin authentication login page
│   ├── logout.php            # Session destruction logout
│   ├── dashboard.php        # CMS Dashboard overview
│   ├── includes/             # Admin layout components
│   │   ├── admin_header.php
│   │   ├── admin_sidebar.php
│   │   └── admin_footer.php
│   ├── hero/                 # Hero section manager
│   ├── tentang/              # About section manager
│   ├── program/              # Program CRUD module
│   ├── fasilitas/            # Facility CRUD module with image upload
│   ├── galeri/               # Gallery CRUD module with image upload
│   ├── prestasi/             # Achievement CRUD module
│   ├── guru/                 # Teacher CRUD module with photo upload
│   ├── faq/                  # FAQ CRUD module
│   ├── kontak/               # Messages inbox module
│   ├── monitoring/           # System activity logs monitor
│   └── settings/             # Website settings manager
│
├── database/
│   └── sekolah.sql           # Database schema & initial seed script
│
└── README.md                 # Project documentation & setup guide
```

---

## 🛠️ Installation & Setup Guide (XAMPP / Apache / PHP 8 / MySQL)

### Step 1: Place Project Files
Ensure the project folder is placed inside your XAMPP `htdocs` directory:
```
/Applications/XAMPP/xamppfiles/htdocs/SMP SAMBA
```
*(Or `C:\xampp\htdocs\SMP SAMBA` on Windows)*.

### Step 2: Import Database
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Open your browser and navigate to **phpMyAdmin**:
   `http://localhost/phpmyadmin`
3. Create a new database named `sekolah_db` (utf8mb4_unicode_ci).
4. Click **Import** tab, choose the file:
   `SMP SAMBA/database/sekolah.sql`
5. Click **Go** to execute the script and import all tables and seed data.

*Note: The system also includes an automatic database check in `includes/database.php` which creates `sekolah_db` if it does not exist.*

### Step 3: Access Applications

- **Public Website**:
  `http://localhost/SMP%20SAMBA/`

- **Admin CMS Dashboard**:
  `http://localhost/SMP%20SAMBA/admin/login.php`

---

## 🔑 Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

---

## 🛡️ Security & Performance Standards
- Built without third-party frameworks for ultra-fast load times.
- Safe input sanitization (`htmlspecialchars`, `ENT_QUOTES`) preventing XSS attacks.
- PDO Prepared Statements protecting against SQL Injection.
- Password hashing with Bcrypt algorithm (`password_hash`).
- Native CSS Grid & Flexbox ensuring seamless responsiveness across Desktop, Tablet, and Mobile devices.
