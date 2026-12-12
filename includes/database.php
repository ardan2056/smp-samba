<?php
/**
 * Database Connection Helper (PDO)
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/config.php';

function getDBConnection() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Attempt to connect without DB_NAME to create database if not exists
            try {
                $dsnNoDb = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=" . DB_CHARSET;
                $tmpPdo = new PDO($dsnNoDb, DB_USER, DB_PASS, $options);
                $tmpPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $ex) {
                die("<div style='font-family:sans-serif; padding: 20px; background:#ffebee; color:#c62828; border-radius:8px; margin:20px;'>
                    <h3>Database Connection Error</h3>
                    <p>Unable to connect to MySQL server: " . htmlspecialchars($ex->getMessage()) . "</p>
                    <p>Please check your MySQL server and configuration in <code>includes/config.php</code>.</p>
                </div>");
            }
        }

        // Auto-import schema & seed data if database is empty
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        if (empty($tables)) {
            $sqlPath = BASE_DIR . '/database/sekolah.sql';
            if (file_exists($sqlPath)) {
                $sqlContent = file_get_contents($sqlPath);
                // Ensure tables are created inside the configured DB_NAME instead of hardcoded sekolah_db
                $sqlContent = preg_replace('/^\s*CREATE\s+DATABASE\b.*?;\s*$/mi', '', $sqlContent);
                $sqlContent = preg_replace('/^\s*USE\s+`?[^`;\s]+`?\s*;\s*$/mi', '', $sqlContent);
                $pdo->exec($sqlContent);
            }
        }
    }

    return $pdo;
}
