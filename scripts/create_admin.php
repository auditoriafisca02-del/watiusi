<?php
// scripts/create_admin.php
// Usage: php scripts/create_admin.php email password "Full Name"
require __DIR__ . '/../src/db.php';
if ($argc < 3) {
    echo "Usage: php create_admin.php email password [name]\n";
    exit(1);
}
$email = $argv[1];
$pass = $argv[2];
$name = $argv[3] ?? null;
$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo = pdo();
$stmt = $pdo->prepare('INSERT INTO users (email, password_hash, name, role) VALUES (?, ?, ?, "admin")');
try {
    $stmt->execute([$email, $hash, $name]);
    echo "Admin user created: {$email}\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
