-- ============================================
-- Local Job Board - Database Setup Script
-- ============================================
-- NOTE: Replace 'YOUR_DATABASE_NAME' with the actual database name.
-- Your teammate will configure this.
-- ============================================

-- CREATE DATABASE IF NOT EXISTS YOUR_DATABASE_NAME;
-- USE YOUR_DATABASE_NAME;

-- ============================================
-- Jobs Table
-- ============================================
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location_area VARCHAR(255) NOT NULL,
    min_cgpa DECIMAL(3,2) DEFAULT 0.00,
    min_age INT DEFAULT 18,
    max_age INT DEFAULT 65,
    salary VARCHAR(100),
    job_type ENUM('Full-Time', 'Part-Time', 'Internship', 'Contract', 'Freelance') DEFAULT 'Full-Time',
    contact_email VARCHAR(255),
    contact_phone VARCHAR(20),
    posted_by VARCHAR(255),
    posted_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    expiry_date DATE NOT NULL,
    status ENUM('active', 'expired', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- Index for faster filtering queries
-- ============================================
CREATE INDEX idx_location ON jobs(location_area);
CREATE INDEX idx_cgpa ON jobs(min_cgpa);
CREATE INDEX idx_age ON jobs(min_age, max_age);
CREATE INDEX idx_status ON jobs(status);
CREATE INDEX idx_expiry ON jobs(expiry_date);

-- ============================================
-- Event Scheduler for Auto-Expiry
-- Must be enabled: SET GLOBAL event_scheduler = ON;
-- ============================================
-- This event runs every day at midnight and marks expired jobs
CREATE EVENT IF NOT EXISTS auto_expire_jobs
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
    UPDATE jobs 
    SET status = 'expired' 
    WHERE expiry_date < CURDATE() AND status = 'active';
