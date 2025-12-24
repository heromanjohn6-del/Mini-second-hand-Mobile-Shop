<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // XAMPP default
define('DB_PASS', '');         // empty password
define('DB_NAME', 'swapcell_db');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
