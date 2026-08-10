# StudyMate AI frontend merge

This copy uses the frontend from `studymate-ai-frontend.zip` as the main
interface while keeping the working PHP/MySQL backend underneath it.

## Preview the friend UI

After copying this project into XAMPP, open:

`http://localhost/StudyMateAI/public/`

The main pages now use the friend visual style and real database queries. The
AI Workspace uses the existing Gemini endpoint, and document pages connect to
the existing summary, flashcard, quiz, upload, and quiz-submission handlers.

The primary pages are:

- `public/dashboard.php`
- `public/course.php`
- `public/upload.php`
- `public/document.php`
- `public/flashcards.php`
- `public/quiz.php`

The functional navigation pages are:

- `public/documents.php`
- `public/ai-workspace.php`
- `public/flashcards-library.php`
- `public/quizzes.php`
- `public/progress.php`
- `public/profile.php`
- `public/settings.php`

Spotify is not included. Gemini is configured in the private
`config/local.php` file. The old demo copy under `public/friend-ui/` is not
needed by the final package.

The connected pages also include real quiz/flashcard deletion, user-owned
admin deletion, and server-side sorting controls for the main study lists.

Run `database/migration_saas_hardening_mariadb104.sql` when upgrading an
existing XAMPP MariaDB 10.4 database. It adds missing SaaS/admin/chat columns
and indexes without dropping student data and avoids stored procedures. The
older `migration_saas_hardening.sql` remains available for servers without
the `#1558 mysql.proc` mismatch.
