<?php
/**
 * CMS Delete Program Handler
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
        // Fetch title for logging
        $stmt = $pdo->prepare("SELECT title FROM program WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $prog = $stmt->fetch();

        $deleteStmt = $pdo->prepare("DELETE FROM program WHERE id = :id");
        $deleteStmt->execute([':id' => $id]);

        logActivity($_SESSION['admin_username'], "Menghapus Program ID #$id (" . ($prog['title'] ?? '') . ")", 'Program', 'Success');
        setFlash('success', 'Program berhasil dihapus.');
    } catch (Exception $e) {
        setFlash('danger', 'Gagal menghapus program: ' . $e->getMessage());
    }
}

header('Location: index.php');
exit;
