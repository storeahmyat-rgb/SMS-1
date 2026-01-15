<?php
// Run this once after configuring includes/config.php to create DB schema and default admin.
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$sqlFile = __DIR__ . '/sql/schema.sql';
if (!file_exists($sqlFile)) {
    echo "Missing schema file: $sqlFile\n";
    exit(1);
}

$sql = file_get_contents($sqlFile);
$pdo = null;
try {
    $pdo = getPDO();
    $pdo->beginTransaction();
    $pdo->exec($sql);

    // Create default super admin
    $username = 'admin';
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role, full_name, created_at) VALUES (:u, :h, :r, :n, NOW())');
    $stmt->execute([':u'=>$username, ':h'=>$hash, ':r'=>'super_admin', ':n'=>'Default Admin']);

    $pdo->commit();

    echo "Schema created and default admin inserted.\n";
    echo "Default admin credentials:\n";
    echo "  username: $username\n";
    echo "  password: $password\n";
    echo "Please change the password after first login.\n";
} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    echo 'Setup failed: ' . $e->getMessage() . "\n";
    exit(1);
}
