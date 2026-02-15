-- Schemat bazy danych dla systemu rejestracji Metin2
CREATE DATABASE IF NOT EXISTS metin2_accounts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE metin2_accounts;

CREATE TABLE IF NOT EXISTS accounts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login       VARCHAR(32) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- bcrypt hash
    email       VARCHAR(128) NOT NULL UNIQUE,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login  DATETIME DEFAULT NULL,
    is_banned   TINYINT(1) DEFAULT 0,
    ip_register VARCHAR(45) DEFAULT NULL        -- obsługa IPv6
) ENGINE=InnoDB;

-- Indeksy
CREATE INDEX idx_email ON accounts(email);
CREATE INDEX idx_login ON accounts(login);
