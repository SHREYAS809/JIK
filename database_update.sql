-- Database Update for Jobs in Kolar

USE jobs_in_kolar;

-- 1. Create Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert Default Categories
INSERT IGNORE INTO categories (name, icon) VALUES 
('Manufacturing Industries', 'bi-factory'),
('Technology', 'bi-laptop'),
('Healthcare', 'bi-heart-pulse'),
('Education', 'bi-mortarboard'),
('Retail', 'bi-shop'),
('Hospitality', 'bi-cup-hot'),
('Construction', 'bi-building-fill'),
('Logistics', 'bi-truck');

-- 2. Create Location System Tables
CREATE TABLE IF NOT EXISTS taluks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Insert Kolar Taluks
INSERT IGNORE INTO taluks (name) VALUES 
('Kolar'), ('Bangarapet'), ('Malur'), ('Mulbagal'), ('Srinivaspur'), ('KGF');

CREATE TABLE IF NOT EXISTS areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taluk_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    FOREIGN KEY (taluk_id) REFERENCES taluks(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Update Jobs Table
ALTER TABLE jobs ADD COLUMN category_id INT AFTER employer_id;
ALTER TABLE jobs ADD COLUMN taluk_id INT AFTER location;
ALTER TABLE jobs ADD COLUMN area_id INT AFTER taluk_id;
ALTER TABLE jobs ADD COLUMN pincode VARCHAR(10) AFTER area_id;
ALTER TABLE jobs ADD COLUMN is_women_friendly TINYINT(1) DEFAULT 0 AFTER type;

-- Migration: Attempt to map old string categories to new IDs
UPDATE jobs SET category_id = (SELECT id FROM categories WHERE name = 'Technology' LIMIT 1) WHERE category = 'it';
UPDATE jobs SET category_id = (SELECT id FROM categories WHERE name = 'Healthcare' LIMIT 1) WHERE category = 'healthcare';
UPDATE jobs SET category_id = (SELECT id FROM categories WHERE name = 'Education' LIMIT 1) WHERE category = 'education';
-- Replace Government Jobs with Manufacturing
UPDATE jobs SET category_id = (SELECT id FROM categories WHERE name = 'Manufacturing Industries' LIMIT 1) WHERE category = 'government';

-- 4. Update Users Table for Premium & Location
ALTER TABLE users ADD COLUMN is_premium TINYINT(1) DEFAULT 0 AFTER role;
-- Note: Some columns like bio, skills already exist in UserModel but maybe not in DB?
-- Checking UserModel again: bio, education, experience, skills, qualification, address, linkedin, portfolio, profile_pic, education_json, experience_json, certifications_json, projects_json, languages_json, soft_skills, tools, achievements, hobbies
-- Let's add them if missing in users table
ALTER TABLE users ADD COLUMN IF NOT EXISTS qualification VARCHAR(255) AFTER phone;
ALTER TABLE users ADD COLUMN IF NOT EXISTS address TEXT AFTER qualification;
ALTER TABLE users ADD COLUMN IF NOT EXISTS linkedin VARCHAR(255) AFTER address;
ALTER TABLE users ADD COLUMN IF NOT EXISTS portfolio VARCHAR(255) AFTER linkedin;
ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_pic VARCHAR(255) AFTER portfolio;
ALTER TABLE users ADD COLUMN IF NOT EXISTS bio TEXT AFTER profile_pic;
ALTER TABLE users ADD COLUMN IF NOT EXISTS education_json JSON AFTER bio;
ALTER TABLE users ADD COLUMN IF NOT EXISTS experience_json JSON AFTER education_json;
ALTER TABLE users ADD COLUMN IF NOT EXISTS certifications_json JSON AFTER experience_json;
ALTER TABLE users ADD COLUMN IF NOT EXISTS projects_json JSON AFTER certifications_json;
ALTER TABLE users ADD COLUMN IF NOT EXISTS languages_json JSON AFTER projects_json;
ALTER TABLE users ADD COLUMN IF NOT EXISTS skills TEXT AFTER languages_json;
ALTER TABLE users ADD COLUMN IF NOT EXISTS soft_skills TEXT AFTER skills;
ALTER TABLE users ADD COLUMN IF NOT EXISTS tools TEXT AFTER soft_skills;
ALTER TABLE users ADD COLUMN IF NOT EXISTS achievements TEXT AFTER tools;
ALTER TABLE users ADD COLUMN IF NOT EXISTS hobbies TEXT AFTER achievements;
