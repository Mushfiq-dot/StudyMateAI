<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/course.php');
}

verify_csrf();

$courseCode = strtoupper(post_string('course_code', 30));
$courseName = post_string('course_name', 150);
$semester = post_string('semester', 50);
$description = post_string('description', 5000);

if ($courseCode === '' || $courseName === '') {
    set_flash('error', 'Course code and course name are required.');
    redirect('public/course.php');
}

$duplicate = $pdo->prepare('SELECT course_id FROM courses WHERE user_id = ? AND course_code = ? LIMIT 1');
$duplicate->execute([current_user_id(), $courseCode]);

if ($duplicate->fetch()) {
    set_flash('error', 'You already have a course with that code.');
    redirect('public/course.php');
}

try {
    $insert = $pdo->prepare(
        'INSERT INTO courses (user_id, course_code, course_name, description, semester)
         VALUES (?, ?, ?, ?, ?)'
    );
    $insert->execute([
        current_user_id(),
        $courseCode,
        $courseName,
        $description !== '' ? $description : null,
        $semester !== '' ? $semester : null
    ]);
} catch (PDOException $exception) {
    if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
        set_flash('error', 'You already have a course with that code.');
    } else {
        error_log('Course creation failed: ' . $exception->getMessage());
        set_flash('error', 'The course could not be created.');
    }
    redirect('public/course.php');
}

$courseId = (int) $pdo->lastInsertId();
set_flash('success', 'Course created. You can upload a PDF now.');
redirect('public/course.php?course_id=' . $courseId);
