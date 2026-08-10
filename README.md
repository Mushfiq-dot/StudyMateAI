# StudyMate AI

StudyMate AI is a PHP 8.2/MariaDB study workspace for turning course PDFs
into searchable text, Gemini summaries, flashcards, quizzes, and progress.
The current interface is the connected friend-provided design; the old demo
pages are not part of the working navigation.

## Included

- Account registration, login, logout, and session revalidation
- Student-owned course CRUD (create, edit, delete)
- Student-owned PDF upload, processing, and document deletion
- Quiz and flashcard deletion with ownership checks
- Server-side sorting for courses, documents, quizzes, and flashcards
- Gemini summaries, flashcards, quizzes, and document-aware Study Buddy chat
- Quiz attempts with server-side scoring
- Profile and password updates
- Administrator login, audit logging, user activate/block controls, and protected user deletion
- CSRF protection, prepared SQL statements, ownership checks, upload checks,
  safe Markdown rendering, and production-friendly error handling

## Setup in XAMPP

1. Copy this `StudyMateAI` folder into `/Applications/XAMPP/xamppfiles/htdocs/`.
2. Start Apache and MySQL in XAMPP.
3. Create/select the `studymate_db` database in phpMyAdmin.
4. For a new database, import `database/schema.sql`.
5. For your existing database, import `database/migration_saas_hardening_mariadb104.sql` if XAMPP shows the `#1558 mysql.proc` error. Otherwise, `database/migration_saas_hardening.sql` is also supported.
6. Copy `config/local.php.example` to `config/local.php`.
7. Put your local database password and Gemini key in `config/local.php`.
8. Open `http://localhost/StudyMateAI/`.

The package includes the PDF parser under `vendor/`. If you need to rebuild
dependencies, run `composer install` from the project folder.

## Local configuration

Keep `config/local.php` private. Never commit it or place the Gemini key in
HTML or JavaScript.

```php
<?php
return [
    'app_env' => 'local',
    'base_url' => '/StudyMateAI',
    'db_host' => '127.0.0.1',
    'db_name' => 'studymate_db',
    'db_user' => 'root',
    'db_password' => '',
    'gemini_api_key' => 'PASTE_YOUR_KEY_HERE',
    'gemini_model' => 'gemini-3.5-flash'
];
```

## First test

1. Register a test account and verify it appears in `users`.
2. Create a course, edit it, and upload a text-based PDF.
3. Open the document and generate a summary, flashcards, and quiz.
4. Submit the quiz and confirm the score is saved in `quiz_attempts`.
5. Open Profile and test a profile update.
6. Promote one account with `UPDATE users SET role = 'admin' WHERE email = '...';`
   and test the administrator dashboard.

Uploaded PDFs are stored in the project `uploads/` directory and are blocked
from direct PHP execution. Scanned image PDFs require OCR and are rejected if
no readable text can be extracted.
