<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

app_layout_start('Settings', 'settings', ['settings.css']);
?>

<section class="dashboard-hero"><div><span class="eyebrow">Preferences</span><h1>Settings</h1><p>Configure StudyMate features for your study workspace.</p></div></section>
<section class="card form-card narrow-shell"><h2>Gemini AI</h2><p class="muted"> <code>config/local.php</code>. Do not put that file online or share it.</p><div class="friend-note">Spotify has been removed. StudyMate uses Gemini for summaries, flashcards, quizzes, and the AI workspace.</div></section>

<?php app_layout_end(); ?>
