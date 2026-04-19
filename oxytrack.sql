-- OxyTrack Database Schema
CREATE DATABASE IF NOT EXISTS oxytrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oxytrack;

CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_date DATE NOT NULL,
    trees_planted INT DEFAULT 0,
    km_walked DECIMAL(6,2) DEFAULT 0.00,
    eco_habit TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_date (activity_date)
) ENGINE=InnoDB;
