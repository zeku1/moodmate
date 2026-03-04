-- ============================================
-- MoodMate Database Migration
-- Run this file to create the database schema.
-- ============================================

CREATE DATABASE IF NOT EXISTS moodmate
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE moodmate;

-- -----------------------------------------
-- Users Table
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    current_streak INT        NOT NULL DEFAULT 0,
    last_log_date  DATE       DEFAULT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------
-- Mood Logs Table
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS mood_logs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    mood_level  TINYINT      NOT NULL COMMENT '1=Awful, 2=Bad, 3=Okay, 4=Good, 5=Great',
    intensity   TINYINT      NOT NULL DEFAULT 5 COMMENT 'Scale 1-10',
    note        TEXT         DEFAULT NULL,
    tags        VARCHAR(500) DEFAULT NULL COMMENT 'Comma-separated tags',
    log_date    DATE         NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mood_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, log_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------
-- Quotes Table
-- -----------------------------------------
CREATE TABLE IF NOT EXISTS quotes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    content     TEXT         NOT NULL,
    author      VARCHAR(100) NOT NULL DEFAULT 'Anonymous',
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
