<?php
/**
 * CMS Monitoring: Reset Activity Logs Action
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

$pdo = getDBConnection();

try {
    // Truncate all activity logs
    $pdo->exec("TRUNCATE TABLE activity_logs");

    // Insert new initialization record so the system reflects current reset action
    logActivity($_SESSION['admin_username'] ?? 'admin', 'Reset Seluruh Log Aktivitas Sistem', 'Monitoring', 'Success');
    setFlash('success', 'Seluruh riwayat log aktivitas sistem berhasil direset.');
} catch (Exception $e) {
    setFlash('danger', 'Gagal mereset log aktivitas: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . '/admin/monitoring/index.php');
exit;
