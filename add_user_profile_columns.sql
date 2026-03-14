-- Add email and profile_image columns to users table
ALTER TABLE users ADD COLUMN email VARCHAR(255) UNIQUE;
ALTER TABLE users ADD COLUMN profile_image VARCHAR(500);