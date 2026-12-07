<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$stmt = $pdo->prepare('SELECT full_name, email, created_at FROM users WHERE user_id = ? LIMIT 1');
$stmt->execute([current_user_id()]);
$user = $stmt->fetch();

app_layout_start('Profile', 'profile', ['profile.css']);
?>

<section class="dashboard-hero">
    <div><span class="eyebrow">Account</span><h1>Your profile</h1><p>Manage your account details and password.</p></div>
</section>

<section class="card form-card narrow-shell">
    <div class="profile-card">
        <span class="profile-avatar"><?= e(strtoupper(substr((string) ($user['full_name'] ?? 'S'), 0, 1))) ?></span>
        <h2><?= e($user['full_name'] ?? '') ?></h2>
        <p class="muted">Joined <?= e($user['created_at'] ?? '') ?></p>
    </div>
    <hr>
    <form method="post" action="<?= e(app_url('profile/update.php')) ?>" class="stacked-form">
        <?= csrf_field() ?>
        <label for="full_name">Full name</label>
        <input id="full_name" name="full_name" value="<?= e($user['full_name'] ?? '') ?>" maxlength="100" required>
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="<?= e($user['email'] ?? '') ?>" maxlength="190" required>
        <h3>Change password</h3>
        <p class="muted">Leave these fields empty if you do not want to change your password.</p>
        <label for="current_password">Current password</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password">
        <label for="new_password">New password</label>
        <input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password">
        <label for="confirm_password">Confirm new password</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password">
        <button class="button dark" type="submit">Save profile</button>
    </form>
    <a class="button quiet" style="margin-top:14px" href="<?= e(app_url('auth/logout.php')) ?>">Log out</a>
</section>

<?php app_layout_end(); ?>
