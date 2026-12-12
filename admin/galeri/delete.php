<?php
/**
 * CMS Delete Galeri Handler
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT title, image FROM galeri WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $g = $stmt->fetch();

        if ($g) {
            $deleteStmt = $pdo->prepare("DELETE FROM galeri WHERE id = :id");
            $deleteStmt->execute([':id' => $id]);

            if (!empty($g['image'])) {
                deleteUploadedFile($g['image']);
            }

            logActivity($_SESSION['admin_username'], "Menghapus Foto Galeri ID #$id (" . ($g['title'] ?? '') . ")", 'Galeri', 'Success');
            setFlash('success', 'Foto galeri berhasil dihapus.');
        } else {
            setFlash('danger', 'Data foto galeri tidak ditemukan.');
        }
    } catch (Exception $e) {
        setFlash('danger', 'Gagal menghapus foto galeri: ' . $e->getMessage());
    }
}

header('Location: index.php');
exit;
