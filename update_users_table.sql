-- Update users table to support all user types (admin, editor, public_user)
-- Alter role enum to include 'public_user'
ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'editor', 'public_user') DEFAULT 'admin';

-- Add missing columns for public users (skip if already exist)
ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(100) NULL AFTER password;
ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL AFTER full_name;
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT TRUE AFTER last_login;

-- Insert sample editor user (password: editor123 hashed with bcrypt)
INSERT INTO users (username, password, role, full_name) VALUES ('editor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor', 'Sample Editor');

-- Insert sample public user (password: user123 hashed with bcrypt)
INSERT INTO users (username, email, password, role, full_name) VALUES ('user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'public_user', 'Sample User');