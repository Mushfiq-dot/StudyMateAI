# StudyMate AI

StudyMate AI is a PHP and MariaDB study workspace for turning course PDFs
into searchable text, Gemini summaries, flashcards, quizzes, and progress
tracking. It was developed as a CSE311 database course project.

## Main Features

- User registration, login, logout, and profile management
- Course CRUD with sorting and ownership checks
- PDF upload, text extraction, search, and document deletion
- Gemini-generated summaries, flashcards, quizzes, and Study Buddy chat
- Quiz attempts with server-side scoring
- Flashcard review, sorting, and deletion
- Administrator dashboard with audit logs and user controls
- CSRF protection, prepared SQL statements, and upload validation

## Technologies

- PHP 8.2+
- MariaDB through XAMPP's MySQL service
- HTML, CSS, and JavaScript
- Gemini API
- `smalot/pdfparser`

## Setup in XAMPP

1. Copy the `StudyMateAI` folder into:

   ```text
   /Applications/XAMPP/xamppfiles/htdocs/
   ```

2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Create or select a database named `studymate_db`.
5. For a new database, import `database/schema.sql`.
6. For an existing database, import:

   ```text
   database/migration_saas_hardening_mariadb104.sql
   ```

   This migration is recommended if phpMyAdmin shows the `#1558 mysql.proc`
   error.

7. Create the local configuration:

   ```bash
   cp config/local.php.example config/local.php
   ```

8. Add your database password and Gemini API key to `config/local.php`.
9. Open the application:

   ```text
   http://localhost/StudyMateAI/
   ```

If the `vendor/` directory is missing, run `composer install` in the project
folder.

## Local Configuration

Keep `config/local.php` private. Never upload it, your API key, database
password, uploaded PDFs, or database backups to GitHub.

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

## First Test

1. Register a test account.
2. Create and edit a course.
3. Upload a text-based PDF.
4. Generate a summary, flashcards, and quiz.
5. Submit the quiz and check the saved score.
6. Test deletion, sorting, profile update, and Study Buddy chat.

To create an administrator for testing, run this in phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'your-test-email@example.com';
```

Uploaded PDFs are stored in `uploads/`. The default upload limit is 10 MB.
Scanned image PDFs may require OCR and may not produce readable text.
