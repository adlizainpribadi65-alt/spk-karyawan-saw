<?php
require_once 'includes/db.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);

    echo "<div style='font-family: sans-serif; padding: 20px; border: 1px solid #4CAF50; background: #e8f5e9; color: #2e7d32; border-radius: 8px;'>";
    echo "<h3>✅ Success!</h3>";
    echo "The password for <strong>'admin'</strong> has been updated to <strong>'admin123'</strong>.<br><br>";
    echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px;'>Go to Login Page</a>";
    echo "</div>";
} catch (PDOException $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; border: 1px solid #f44336; background: #ffebee; color: #c62828; border-radius: 8px;'>";
    echo "<h3>❌ Error</h3>";
    echo "Failed to update database: " . $e->getMessage();
    echo "</div>";
}
?>