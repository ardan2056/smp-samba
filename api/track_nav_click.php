<?php
/**
 * API Endpoint: Track Header Navigation Click
 * Records visitor clicks on public header navbar sections
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Get request data (JSON or POST)
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

$sectionId = '';
if (is_array($data) && !empty($data['section'])) {
    $sectionId = trim($data['section']);
} elseif (!empty($_POST['section'])) {
    $sectionId = trim($_POST['section']);
}

// Strip leading '#' if present
$sectionId = ltrim($sectionId, '#');
$sectionId = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $sectionId));

if (empty($sectionId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid section ID']);
    exit;
}

// Section title and icon mapping dictionary
$knownSections = [
    'tentang'   => ['title' => 'Tentang Sekolah', 'icon' => 'bi-info-circle-fill'],
    'program'   => ['title' => 'Program Unggulan', 'icon' => 'bi-book-fill'],
    'fasilitas' => ['title' => 'Fasilitas Sekolah', 'icon' => 'bi-building-fill'],
    'galeri'    => ['title' => 'Galeri Foto', 'icon' => 'bi-images'],
    'prestasi'  => ['title' => 'Prestasi Juara', 'icon' => 'bi-trophy-fill'],
    'guru'      => ['title' => 'Guru & Pengajar', 'icon' => 'bi-people-fill'],
    'testimoni' => ['title' => 'Testimoni', 'icon' => 'bi-chat-quote-fill'],
    'faq'       => ['title' => 'FAQ Pertanyaan', 'icon' => 'bi-question-circle-fill'],
    'kontak'    => ['title' => 'Informasi Kontak', 'icon' => 'bi-geo-alt-fill'],
];

$sectionTitle = $knownSections[$sectionId]['title'] ?? ucfirst($sectionId);
$sectionIcon = $knownSections[$sectionId]['icon'] ?? 'bi-link-45deg';

try {
    $pdo = getDBConnection();

    // 1. Upsert into nav_clicks
    $stmt = $pdo->prepare("
        INSERT INTO nav_clicks (section_id, section_title, nav_icon, click_count, last_clicked_at)
        VALUES (?, ?, ?, 1, NOW())
        ON DUPLICATE KEY UPDATE 
            click_count = click_count + 1,
            last_clicked_at = NOW(),
            section_title = VALUES(section_title),
            nav_icon = VALUES(nav_icon)
    ");
    $stmt->execute([$sectionId, $sectionTitle, $sectionIcon]);

    // 2. Insert into nav_click_logs
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $logStmt = $pdo->prepare("
        INSERT INTO nav_click_logs (section_id, ip_address, user_agent, clicked_at)
        VALUES (?, ?, ?, NOW())
    ");
    $logStmt->execute([$sectionId, $ip, substr($ua, 0, 500)]);

    // Fetch updated count
    $countStmt = $pdo->prepare("SELECT click_count FROM nav_clicks WHERE section_id = ?");
    $countStmt->execute([$sectionId]);
    $currentCount = $countStmt->fetchColumn();

    echo json_encode([
        'success'     => true,
        'section_id'  => $sectionId,
        'click_count' => (int)$currentCount
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
