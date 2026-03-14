-- Create Super Admin User (ID 1)
-- This script ensures there's always a super admin that cannot be deleted

-- First, check if user ID 1 exists
SELECT 'Checking for existing super admin...' as status;

-- If no user with ID 1 exists, create one
INSERT IGNORE INTO users (id, username, email, password, full_name, role, is_active, created_at) 
VALUES (
    1, 
    'superadmin', 
    'admin@media-for-life.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'Super Administrator', 
    'admin', 
    1, 
    NOW()
);

-- Update existing user ID 1 to ensure it has super admin properties
UPDATE users SET 
    role = 'admin',
    is_active = 1,
    username = 'superadmin',
    email = 'admin@media-for-life.com'
WHERE id = 1;

SELECT 'Super admin setup complete!' as status;
SELECT id, username, email, role, is_active FROM users WHERE id = 1;
