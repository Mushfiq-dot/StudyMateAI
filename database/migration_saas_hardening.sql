-- StudyMate AI SaaS hardening migration
-- Run once against the existing studymate_db database.
-- It is designed to be safe when the admin migration was already imported.

USE studymate_db;

DELIMITER //

DROP PROCEDURE IF EXISTS sm_add_column//
CREATE PROCEDURE sm_add_column(
    IN p_table VARCHAR(64),
    IN p_column VARCHAR(64),
    IN p_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_schema = DATABASE() AND table_name = p_table AND column_name = p_column
    ) THEN
        SET @sm_sql = CONCAT(
            'ALTER TABLE `', p_table, '` ADD COLUMN `', p_column, '` ', p_definition
        );
        PREPARE sm_stmt FROM @sm_sql;
        EXECUTE sm_stmt;
        DEALLOCATE PREPARE sm_stmt;
    END IF;
END//

DROP PROCEDURE IF EXISTS sm_add_index//
CREATE PROCEDURE sm_add_index(
    IN p_table VARCHAR(64),
    IN p_index VARCHAR(64),
    IN p_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.statistics
        WHERE table_schema = DATABASE() AND table_name = p_table AND index_name = p_index
    ) THEN
        SET @sm_sql = CONCAT('ALTER TABLE `', p_table, '` ADD INDEX `', p_index, '` ', p_definition);
        PREPARE sm_stmt FROM @sm_sql;
        EXECUTE sm_stmt;
        DEALLOCATE PREPARE sm_stmt;
    END IF;
END//

DELIMITER ;

CALL sm_add_column('users', 'profile_image', 'VARCHAR(255) NULL AFTER password_hash');
CALL sm_add_column('users', 'role', 'ENUM(''student'',''moderator'',''admin'') NOT NULL DEFAULT ''student'' AFTER account_status');
CALL sm_add_column('courses', 'course_status', 'ENUM(''draft'',''active'',''archived'') NOT NULL DEFAULT ''active'' AFTER semester');
CALL sm_add_column('documents', 'moderation_status', 'ENUM(''pending'',''approved'',''rejected'') NOT NULL DEFAULT ''approved'' AFTER processing_status');
CALL sm_add_column('documents', 'moderated_by', 'INT UNSIGNED NULL AFTER moderation_status');
CALL sm_add_column('documents', 'moderated_at', 'DATETIME NULL AFTER moderated_by');
CALL sm_add_column('study_sessions', 'duration_minutes', 'INT UNSIGNED NULL AFTER ended_at');
CALL sm_add_column('study_sessions', 'session_notes', 'TEXT NULL AFTER duration_minutes');

DROP PROCEDURE sm_add_column;

-- Normalize the account status values used by the SaaS code. Older versions
-- used "suspended"; those accounts remain blocked after this conversion.
ALTER TABLE users
    MODIFY account_status ENUM('active', 'suspended', 'blocked') NOT NULL DEFAULT 'active';
UPDATE users SET account_status = 'blocked' WHERE account_status = 'suspended';
ALTER TABLE users
    MODIFY account_status ENUM('active', 'blocked') NOT NULL DEFAULT 'active';
ALTER TABLE users
    MODIFY email VARCHAR(190) NOT NULL;

CREATE TABLE IF NOT EXISTS admin_audit_logs (
    admin_log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_user_id INT UNSIGNED NULL,
    action_type ENUM('login', 'create', 'update', 'delete', 'status_change', 'settings_update') NOT NULL,
    entity_type ENUM('user', 'course', 'document', 'setting', 'system') NOT NULL,
    entity_id BIGINT UNSIGNED NULL,
    details TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_admin_logs_user FOREIGN KEY (admin_user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_admin_logs_user_date (admin_user_id, created_at),
    INDEX idx_admin_logs_entity (entity_type, entity_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS site_settings (
    setting_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_by INT UNSIGNED NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_site_settings_user FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS chat_messages (
    chat_message_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    role ENUM('user', 'assistant') NOT NULL,
    message_text TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chat_messages_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_chat_messages_user (user_id, created_at)
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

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

CALL sm_add_index('users', 'idx_users_role', '(role)');
CALL sm_add_index('courses', 'idx_courses_user_status', '(user_id, course_status)');
CALL sm_add_index('documents', 'idx_documents_moderation_status', '(moderation_status)');
CALL sm_add_index('study_sessions', 'idx_sessions_user_started', '(user_id, started_at)');
CALL sm_add_index('quiz_attempts', 'idx_attempts_user_status', '(user_id, attempt_status)');
CALL sm_add_index('flashcards', 'idx_flashcards_document_active', '(document_id, is_active)');

DROP PROCEDURE sm_add_index;

-- The current application treats only "active" accounts as usable.
-- Existing "suspended" values from an older schema remain untouched.
