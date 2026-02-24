<?php
/**
 * Quick fix: Generate correct bcrypt hash and update admin password
 * DELETE THIS FILE after running!
 */
require_once __DIR__ . '/config.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

// Update admin password
$stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

echo "<h2>Admin password berhasil di-reset!</h2>";
echo "<p><strong>Username:</strong> admin</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><strong>New hash:</strong> $hash</p>";
echo "<br><p style='color:red; font-weight:bold;'>⚠️ HAPUS FILE INI setelah selesai! (fix_password.php)</p>";
echo "<br><a href='admin/login.php'>→ Login ke Admin</a>";
