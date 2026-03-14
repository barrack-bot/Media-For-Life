-- Public users table for user registration and authentication
CREATE TABLE IF NOT EXISTS public_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- Update post_comments table to include user_id for authenticated comments
ALTER TABLE post_comments
ADD COLUMN user_id INT NULL AFTER post_id,
ADD FOREIGN KEY (user_id) REFERENCES public_users(id) ON DELETE SET NULL;

-- Insert sample public user (password: user123 hashed with bcrypt)
INSERT INTO public_users (username, email, password, full_name) VALUES
('user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sample User');