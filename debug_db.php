<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $host = 'localhost';
    $db = 'dss_saw';
    $user = 'root';
    $pass = ''; 
    $charset = 'utf8mb4';

    echo "Attempting connection to MySQL (host: $host)...<br>\n";
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected safely.<br>\n";

    echo "Ensuring database exists...<br>\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`;");
    $pdo->exec("USE `$db`;");
    echo "Using database: $db<br>\n";

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(", ", $tables) . "<br>\n";

    if (!in_array('users', $tables)) {
        echo "Users table missing. Running SQL...<br>\n";
        $sqlPath = __DIR__ . '/database.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Splitting by ; and removing comments to handle multi-statement
            $queries = explode(';', $sql);
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    $pdo->exec($query);
                }
            }
            echo "SQL script executed.<br>\n";
        } else {
            echo "Error: database.sql not found at $sqlPath<br>\n";
        }
    } else {
        echo "Users table already exists.<br>\n";
    }

    echo "Syncing admin user...<br>\n";
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, 'Administrator') ON DUPLICATE KEY UPDATE password = ?");
    $stmt->execute(['admin', $hash, $hash]);
    echo "Admin synced successfully.<br>\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "<br>\n";
    echo "In line " . $e->getLine() . "<br>\n";
}
?>
