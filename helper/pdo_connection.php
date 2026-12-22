<?php
require_once __DIR__ . '/app_config.php';
$db_host = app_config('DB_HOST', '127.0.0.1');
$db_user = app_config('DB_USER', 'root');
$db_pass = app_config('DB_PASSWORD');
$db_name = app_config('DB_NAME', 'toy_world_demo');

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    // Make PDO available globally for permission checking
    $GLOBALS['pdo'] = $pdo;
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
