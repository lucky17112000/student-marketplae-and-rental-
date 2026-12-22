-- /shared-login
CREATE DATABASE IF NOT EXISTS `campus-marketplace` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `campus-marketplace`.common_table (
 user_id INT AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role VARCHAR(20) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- /database
CREATE DATABASE IF NOT EXISTS `moderator` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `moderator`;

-- /profile
CREATE TABLE IF NOT EXISTS moderator_profiles (
 user_id INT NOT NULL PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 username VARCHAR(20) NOT NULL UNIQUE,
 phone VARCHAR(15) NOT NULL,
 department VARCHAR(80) NOT NULL DEFAULT '',
 student_id VARCHAR(20) NOT NULL UNIQUE,
 status VARCHAR(20) NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- /verification
CREATE TABLE IF NOT EXISTS user_verifications (
 user_id INT NOT NULL PRIMARY KEY,
 moderator_id INT NULL,
 verification_status VARCHAR(20) NOT NULL DEFAULT 'pending',
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_verification_status (verification_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- /review
CREATE TABLE IF NOT EXISTS product_reviews (
 product_id INT NOT NULL PRIMARY KEY,
 moderator_id INT NULL,
 review_status VARCHAR(20) NOT NULL DEFAULT 'pending',
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_review_status (review_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- /reports
CREATE TABLE IF NOT EXISTS reports (
 report_id INT AUTO_INCREMENT PRIMARY KEY,
 subject VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 reporter_id INT NULL,
 reported_user_id INT NULL,
 status VARCHAR(20) NOT NULL DEFAULT 'pending',
 resolution TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 KEY idx_reports_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- /history
CREATE TABLE IF NOT EXISTS moderation_logs (
 log_id INT AUTO_INCREMENT PRIMARY KEY,
 moderator_id INT NOT NULL,
 action VARCHAR(100) NOT NULL,
 details VARCHAR(255) NOT NULL DEFAULT '',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 KEY idx_moderation_history (moderator_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
