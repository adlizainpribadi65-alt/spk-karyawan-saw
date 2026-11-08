<?php
$host = 'localhost';
$db = 'dss_saw';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

try {
    // 1. Connect without database first
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 2. Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`;");
    $pdo->exec("USE `$db`;");
    
    // 3. Robust SQL Import if missing
    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
    if (!$tableExists) {
        $sqlPath = __DIR__ . '/../database.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Splitting by ; and cleaning up to handle multi-statement
            $queries = explode(';', $sql);
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    $pdo->exec($query);
                }
            }
        }
    }
    
    // 4. Force synchronization of admin user password
    $admin_user = 'admin';
    $admin_pass = 'admin123';
    $hash = password_hash($admin_pass, PASSWORD_DEFAULT);
    
    // Using ON DUPLICATE TO simplify
    $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, 'Administrator') ON DUPLICATE KEY UPDATE password = ?");
    $stmt->execute([$admin_user, $hash, $hash]);

} catch (PDOException $e) {
    die("<div style='color:red; font-family: sans-serif;'><strong>Database Error:</strong> " . $e->getMessage() . "</div>");
}

function checkLogin() {
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
}
?>