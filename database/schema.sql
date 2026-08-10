CREATE DATABASE IF NOT EXISTS studymate_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE studymate_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) NULL,
    account_status ENUM('active', 'blocked') NOT NULL DEFAULT 'active',
    role ENUM('student', 'moderator', 'admin') NOT NULL DEFAULT 'student',
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
    course_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_code VARCHAR(30) NOT NULL,
    course_name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    semester VARCHAR(50) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    course_status ENUM('draft', 'active', 'archived') NOT NULL DEFAULT 'active',
    UNIQUE KEY uq_courses_user_code (user_id, course_code),
    INDEX idx_courses_user_status (user_id, course_status),
    CONSTRAINT fk_courses_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS documents (
    document_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    original_file_name VARCHAR(255) NOT NULL,
    stored_file_name VARCHAR(255) NOT NULL UNIQUE,
    file_type ENUM('PDF', 'DOCX') NOT NULL,
    file_size_bytes BIGINT UNSIGNED NOT NULL,
    page_count INT UNSIGNED NULL,
    processing_status ENUM('uploaded', 'processing', 'processed', 'failed') NOT NULL DEFAULT 'uploaded',
    moderation_status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
    moderated_by INT UNSIGNED NULL,
    moderated_at DATETIME NULL,
    error_message TEXT NULL,
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    processed_at DATETIME NULL,
    CONSTRAINT fk_documents_course FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    INDEX idx_documents_course (course_id),
    INDEX idx_documents_status (processing_status),
    INDEX idx_documents_moderation_status (moderation_status),
    CONSTRAINT fk_documents_moderated_by FOREIGN KEY (moderated_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS document_chunks (
    chunk_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_id INT UNSIGNED NOT NULL,
    chunk_number INT UNSIGNED NOT NULL,
    chunk_text LONGTEXT NOT NULL,
    token_count INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_chunks_document_number (document_id, chunk_number),
    CONSTRAINT fk_chunks_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_summaries (
    summary_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_id INT UNSIGNED NOT NULL,
    summary_type ENUM('short', 'detailed') NOT NULL,
    summary_title VARCHAR(200) NULL,
    summary_text LONGTEXT NOT NULL,
    model_name VARCHAR(80) NULL,
    prompt_version VARCHAR(30) NULL,
    generation_status ENUM('pending', 'completed', 'failed') NOT NULL DEFAULT 'pending',
    error_message TEXT NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_summaries_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE CASCADE,
    INDEX idx_summaries_document_status (document_id, generation_status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS flashcards (
    flashcard_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_id INT UNSIGNED NOT NULL,
    source_chunk_id INT UNSIGNED NULL,
    front_text TEXT NOT NULL,
    back_text TEXT NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NULL,
    card_order INT UNSIGNED NULL,
    model_name VARCHAR(80) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_flashcards_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE CASCADE,
    CONSTRAINT fk_flashcards_chunk FOREIGN KEY (source_chunk_id) REFERENCES document_chunks(chunk_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quizzes (
    quiz_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    instructions TEXT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NULL,
    time_limit_minutes INT UNSIGNED NULL,
    generation_status ENUM('pending', 'completed', 'failed') NOT NULL DEFAULT 'pending',
    model_name VARCHAR(80) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quizzes_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_questions (
    quiz_question_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    explanation TEXT NULL,
    points DECIMAL(5, 2) NOT NULL DEFAULT 1.00,
    question_order INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_quiz_question_order (quiz_id, question_order),
    CONSTRAINT fk_quiz_questions_quiz FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_question_options (
    option_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_question_id INT UNSIGNED NOT NULL,
    option_letter CHAR(1) NOT NULL,
    option_text TEXT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    UNIQUE KEY uq_question_option_letter (quiz_question_id, option_letter),
    CONSTRAINT chk_option_letter CHECK (option_letter IN ('A', 'B', 'C', 'D')),
    CONSTRAINT fk_options_question FOREIGN KEY (quiz_question_id) REFERENCES quiz_questions(quiz_question_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS questions (
    question_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    document_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    question_status ENUM('pending', 'answered', 'failed') NOT NULL DEFAULT 'pending',
    asked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_questions_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_questions_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE CASCADE,
    INDEX idx_questions_user_document (user_id, document_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_answers (
    answer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id INT UNSIGNED NOT NULL,
    answer_text LONGTEXT NOT NULL,
    model_name VARCHAR(80) NULL,
    generation_status ENUM('completed', 'failed') NOT NULL,
    feedback_rating TINYINT UNSIGNED NULL,
    generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_answers_question FOREIGN KEY (question_id) REFERENCES questions(question_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_attempts (
    attempt_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    attempt_status ENUM('in_progress', 'completed', 'abandoned') NOT NULL DEFAULT 'in_progress',
    started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    submitted_at DATETIME NULL,
    score_points DECIMAL(6, 2) NULL,
    maximum_points DECIMAL(6, 2) NULL,
    time_spent_seconds INT UNSIGNED NULL,
    CONSTRAINT fk_attempts_quiz FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE,
    CONSTRAINT fk_attempts_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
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

CREATE TABLE IF NOT EXISTS study_sessions (
    session_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    document_id INT UNSIGNED NULL,
    activity_type ENUM('reading', 'quiz', 'ai_chat', 'flashcard', 'summary', 'qa', 'other') NOT NULL DEFAULT 'reading',
    started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ended_at DATETIME NULL,
    duration_minutes INT UNSIGNED NULL,
    session_notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_session_times CHECK (ended_at IS NULL OR ended_at >= started_at),
    CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_sessions_course FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    CONSTRAINT fk_sessions_document FOREIGN KEY (document_id) REFERENCES documents(document_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS search_history (
    search_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NULL,
    search_query VARCHAR(255) NOT NULL,
    results_count INT UNSIGNED NOT NULL DEFAULT 0,
    searched_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_searches_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_searches_course FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS saved_responses (
    saved_response_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    response_type ENUM('summary', 'answer', 'flashcard') NOT NULL,
    summary_id INT UNSIGNED NULL,
    answer_id INT UNSIGNED NULL,
    flashcard_id INT UNSIGNED NULL,
    saved_title VARCHAR(255) NULL,
    saved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_saved_one_target CHECK (
        (summary_id IS NOT NULL) + (answer_id IS NOT NULL) + (flashcard_id IS NOT NULL) = 1
    ),
    CONSTRAINT chk_saved_target_type CHECK (
        (response_type = 'summary' AND summary_id IS NOT NULL AND answer_id IS NULL AND flashcard_id IS NULL)
        OR (response_type = 'answer' AND answer_id IS NOT NULL AND summary_id IS NULL AND flashcard_id IS NULL)
        OR (response_type = 'flashcard' AND flashcard_id IS NOT NULL AND summary_id IS NULL AND answer_id IS NULL)
    ),
    CONSTRAINT fk_saved_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_summary FOREIGN KEY (summary_id) REFERENCES ai_summaries(summary_id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_answer FOREIGN KEY (answer_id) REFERENCES ai_answers(answer_id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_flashcard FOREIGN KEY (flashcard_id) REFERENCES flashcards(flashcard_id) ON DELETE CASCADE
) ENGINE=InnoDB;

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

-- Floating chatbot conversation log (Gemini-powered "Study Buddy")
CREATE TABLE IF NOT EXISTS chat_messages (
    chat_message_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    role ENUM('user', 'assistant') NOT NULL,
    message_text TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chat_messages_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_chat_messages_user (user_id, created_at)
) ENGINE=InnoDB;
