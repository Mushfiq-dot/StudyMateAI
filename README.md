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

  
   http://localhost/StudyMateAI/
   ```

