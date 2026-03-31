-- Run this if admin login fails (e.g. "Invalid email or password").
-- Use the same database as your app (e.g. unimarket or the one in config/database.local.php).
-- Password will be: password

-- Insert admin if not exists, or update password to "password"
INSERT INTO `users` (`name`, `email`, `password`, `role`, `verification_status`, `is_active`)
VALUES ('Super Admin', 'admin@unimarket.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin', 'approved', 1)
ON DUPLICATE KEY UPDATE
    `password` = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
    `role` = 'admin',
    `verification_status` = 'approved',
    `is_active` = 1;
