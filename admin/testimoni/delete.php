<?php
/**
 * CMS Delete Testimoni Handler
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
        $stmt = $pdo->prepare("SELECT name, photo FROM testimoni WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $testi = $stmt->fetch();

        if ($testi) {
            $deleteStmt = $pdo->prepare("DELETE FROM testimoni WHERE id = :id");
            $deleteStmt->execute([':id' => $id]);

            if (!empty($testi['photo'])) {
                deleteUploadedFile($testi['photo']);
            }

            logActivity($_SESSION['admin_username'], "Menghapus Testimoni ID #$id (" . ($testi['name'] ?? '') . ")", 'Testimoni', 'Success');
            setFlash('success', 'Data testimoni berhasil dihapus.');
        } else {
            setFlash('danger', 'Data testimoni tidak ditemukan.');
        }
    } catch (Exception $e) {
        setFlash('danger', 'Gagal menghapus testimoni: ' . $e->getMessage());
    }
}

header('Location: index.php');
exit;
