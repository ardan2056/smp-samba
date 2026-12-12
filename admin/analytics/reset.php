<?php
/**
 * CMS Analytics: Reset Navigation Click Statistics Action
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

try {
    // 1. Reset all click counts to 0 and last_clicked_at to NULL
    $pdo->exec("UPDATE nav_clicks SET click_count = 0, last_clicked_at = NULL");
    
    // 2. Clear click event logs
    $pdo->exec("TRUNCATE TABLE nav_click_logs");

    // 3. Log audit activity
    logActivity($_SESSION['admin_username'] ?? 'admin', 'Reset Statistik Klik Header', 'Analytics', 'Success');
    setFlash('success', 'Seluruh data statistik klik navigasi header berhasil direset menjadi 0.');
} catch (Exception $e) {
    setFlash('danger', 'Gagal mereset data statistik: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . '/admin/analytics/index.php');
exit;
