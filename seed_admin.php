<?php
/**
 * Create or reset the default admin user so login works.
 * Run from project root: php seed_admin.php
 *
 * Email: admin@unimarket.com
 * Password: password
 */

define('BASE_PATH', __DIR__);

$config = file_exists(BASE_PATH . '/config/database.local.php')
    ? require BASE_PATH . '/config/database.local.php'
    : require BASE_PATH . '/config/database.php';

$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=" . ($config['charset'] ?? 'utf8mb4');
try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options'] ?? []);
} catch (PDOException $e) {
    fwrite(STDERR, "Database connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

$email  = 'admin@unimarket.com';
$hash   = password_hash('password', PASSWORD_BCRYPT, ['cost' => 12]);
$name   = 'Super Admin';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    $stmt = $pdo->prepare("UPDATE users SET name = ?, password = ?, role = 'admin', verification_status = 'approved', is_active = 1 WHERE id = ?");
    $stmt->execute([$name, $hash, $existing['id']]);
    echo "Admin user updated. You can log in with:\n  Email: {$email}\n  Password: password\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, verification_status, is_active) VALUES (?, ?, ?, 'admin', 'approved', 1)");
    $stmt->execute([$name, $email, $hash]);
    echo "Admin user created. You can log in with:\n  Email: {$email}\n  Password: password\n";
}
