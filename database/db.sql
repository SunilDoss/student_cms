-- Create database if not exists
CREATE DATABASE IF NOT EXISTS student_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_cms;

-- Create courses table
CREATE TABLE IF NOT EXISTS courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    duration VARCHAR(255) NOT NULL,
    fees DECIMAL(10, 2) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY unique_course_name (name)
);

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NULL,
    mobile VARCHAR(15) NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    registration_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    remark TEXT NULL,
    remark_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY unique_email (email),
    UNIQUE KEY unique_mobile (mobile),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Create student_addresses table
CREATE TABLE IF NOT EXISTS student_addresses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    village VARCHAR(255) NULL,
    address TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert sample courses
INSERT INTO courses (name, duration, fees, is_active, created_at, updated_at) VALUES
('Web Development', '3 months', 1500.00, true, NOW(), NOW()),
('Data Science', '6 months', 3000.00, true, NOW(), NOW()),
('Mobile App Development', '4 months', 2000.00, true, NOW(), NOW());
