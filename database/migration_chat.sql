-- Run this against an existing studymate_db when chat_messages is missing.
-- Safe to re-run because it uses IF NOT EXISTS.

USE studymate_db;

CREATE TABLE IF NOT EXISTS chat_messages (
    chat_message_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    role ENUM('user', 'assistant') NOT NULL,
    message_text TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chat_messages_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_chat_messages_user (user_id, created_at)
) ENGINE=InnoDB;
