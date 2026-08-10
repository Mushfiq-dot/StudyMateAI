<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/course.php');
}

verify_csrf();

$courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
$courseCode = strtoupper(post_string('course_code', 30));
$courseName = post_string('course_name', 150);
$semester = post_string('semester', 50);
$description = post_string('description', 5000);

if (!$courseId || $courseCode === '' || $courseName === '') {
    set_flash('error', 'Course code and course name are required.');
    redirect('public/course.php');
}

try {
    $stmt = $pdo->prepare(
        'UPDATE courses
         SET course_code = ?, course_name = ?, description = ?, semester = ?
         WHERE course_id = ? AND user_id = ?'
    );
    $stmt->execute([
        $courseCode,
        $courseName,
        $description !== '' ? $description : null,
        $semester !== '' ? $semester : null,
        $courseId,
        current_user_id()
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare('SELECT course_id FROM courses WHERE course_id = ? AND user_id = ?');
        $check->execute([$courseId, current_user_id()]);
        if (!$check->fetch()) {
            set_flash('error', 'The course could not be found.');
            redirect('public/course.php');
        }
    }

    set_flash('success', 'Course updated successfully.');
} catch (PDOException $exception) {
    if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
        set_flash('error', 'You already have a course with that code.');
    } else {
        error_log('Course update failed: ' . $exception->getMessage());
        set_flash('error', 'The course could not be updated.');
    }
}

redirect('public/course.php?course_id=' . $courseId);
