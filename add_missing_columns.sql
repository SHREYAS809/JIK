-- Update users table to include missing email verification columns
USE jobs_in_kolar;

ALTER TABLE users 
ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) DEFAULT 0 AFTER role,
ADD COLUMN IF NOT EXISTS verification_token VARCHAR(255) AFTER email_verified,
ADD COLUMN IF NOT EXISTS otp_expires_at TIMESTAMP NULL AFTER verification_token;
