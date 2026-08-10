<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/friend_layout.php';

friend_start('Settings', 'settings', ['settings.css']);
?>

<section class="dashboard-hero"><div><span class="eyebrow">Preferences</span><h1>Settings</h1><p>Configure StudyMate features for your study workspace.</p></div></section>
<section class="card form-card narrow-shell"><h2>Gemini AI</h2><p class="muted">When you are ready, add your Gemini API key to <code>config/local.php</code>. Do not put that file online or share it.</p><div class="friend-note">Spotify has been removed. StudyMate uses Gemini for summaries, flashcards, quizzes, and the AI workspace.</div></section>

<?php friend_end(); ?>
