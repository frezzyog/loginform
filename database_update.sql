-- Database Update Script for Login System
-- Run this script in phpMyAdmin or MySQL command line

-- Add new columns to users table
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS email VARCHAR(255) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS google_id VARCHAR(255) DEFAULT NULL,
MODIFY COLUMN password VARCHAR(255) DEFAULT NULL;

-- Add indexes for better performance
ALTER TABLE users 
ADD INDEX IF NOT EXISTS idx_email (email),
ADD INDEX IF NOT EXISTS idx_google_id (google_id);

-- Make email unique
ALTER TABLE users 
ADD UNIQUE INDEX IF NOT EXISTS unique_email (email);

-- Display current table structure
DESCRIBE users;

-- Note: After running this script, you'll need to update existing user passwords
-- to use password_hash() format. You can do this by having users reset their passwords
-- or by running a migration script to hash existing passwords.
