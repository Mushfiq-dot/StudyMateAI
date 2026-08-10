-- StudyMate AI admin migration
-- Run this once after importing studymate_db.sql.
-- It preserves existing users, courses, and documents.

USE studymate_db;

ALTER TABLE users
    ADD COLUMN role ENUM('student', 'moderator', 'admin') NOT NULL DEFAULT 'student'
        AFTER account_status;

ALTER TABLE users
    ADD INDEX idx_users_role (role);

ALTER TABLE courses
    ADD COLUMN course_status ENUM('draft', 'active', 'archived') NOT NULL DEFAULT 'active'
        AFTER semester;

ALTER TABLE documents
    ADD COLUMN moderation_status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved'
        AFTER processing_status,
    ADD COLUMN moderated_by INT UNSIGNED NULL AFTER moderation_status,
    ADD COLUMN moderated_at DATETIME NULL AFTER moderated_by,
    ADD INDEX idx_documents_moderation_status (moderation_status),
    ADD CONSTRAINT fk_documents_moderated_by
        FOREIGN KEY (moderated_by) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE;

CREATE TABLE admin_audit_logs (
    admin_log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_user_id INT UNSIGNED NULL,
    action_type ENUM(
        'login',
        'create',
        'update',
        'delete',
        'status_change',
        'settings_update'
    ) NOT NULL,
    entity_type ENUM('user', 'course', 'document', 'setting', 'system') NOT NULL,
    entity_id BIGINT UNSIGNED NULL,
    details TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_admin_logs_user
        FOREIGN KEY (admin_user_id) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_admin_logs_user_date (admin_user_id, created_at),
    INDEX idx_admin_logs_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE site_settings (
    setting_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_by INT UNSIGNED NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_site_settings_user
        FOREIGN KEY (updated_by) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS attempt_answers (
    attempt_answer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT UNSIGNED NOT NULL,
    quiz_question_id INT UNSIGNED NOT NULL,
    selected_option_id INT UNSIGNED NULL,
    is_correct TINYINT(1) NULL,
    awarded_points DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    answered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_attempt_question (attempt_id, quiz_question_id),
    CONSTRAINT fk_attempt_answers_attempt FOREIGN KEY (attempt_id) REFERENCES quiz_attempts(attempt_id) ON DELETE CASCADE,
    CONSTRAINT fk_attempt_answers_question FOREIGN KEY (quiz_question_id) REFERENCES quiz_questions(quiz_question_id) ON DELETE CASCADE,
    CONSTRAINT fk_attempt_answers_option FOREIGN KEY (selected_option_id) REFERENCES quiz_question_options(option_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings (setting_key, setting_value)
VALUES
    ('site_name', 'StudyMate AI'),
    ('registration_enabled', '1'),
    ('ai_tutor_enabled', '1'),
    ('quiz_generation_enabled', '1'),
    ('flashcard_generation_enabled', '1'),
    ('maintenance_mode', '0'),
    ('maximum_upload_size_mb', '10'),
    ('require_content_approval', '0')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);

-- After you register your own account normally, promote it with:
-- UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
