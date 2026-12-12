
CREATE DATABASE IF NOT EXISTS portfolio_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'portfolio_user'@'127.0.0.1'
IDENTIFIED BY 'portfolio_pass_123';

CREATE USER IF NOT EXISTS 'portfolio_user'@'localhost'
IDENTIFIED BY 'portfolio_pass_123';

GRANT SELECT, INSERT ON portfolio_db.*
TO 'portfolio_user'@'127.0.0.1';

GRANT SELECT, INSERT ON portfolio_db.*
TO 'portfolio_user'@'localhost';

USE portfolio_db;

CREATE TABLE IF NOT EXISTS contacts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
