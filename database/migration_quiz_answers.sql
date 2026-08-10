-- StudyMate AI quiz answer migration
-- Select the target database in phpMyAdmin before importing this file.
-- It intentionally has no database selector so it also works with hosted
-- databases whose names have a provider prefix.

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
