<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin();
require_once __DIR__ . '/../../includes/app_layout.php';

$userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$courseCount = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$documentCount = (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();
$quizCount = (int) $pdo->query('SELECT COUNT(*) FROM quizzes')->fetchColumn();
$recentUsers = $pdo->query('SELECT user_id, full_name, email, role, account_status, created_at FROM users ORDER BY created_at DESC LIMIT 8')->fetchAll();

app_layout_start('Admin Dashboard', 'admin', ['admin.css', 'markdown.css']);
?>

<section class="dashboard-hero"><div><span class="eyebrow">Administrator workspace</span><h1>Admin Dashboard</h1><p>Monitor StudyMate users, courses, documents, and quizzes from the same database.</p></div><a class="button quiet" href="<?= e(app_url('auth/admin_logout.php')) ?>">Log out</a></section>
<section class="stats"><article class="stat-card"><span class="stat-label">Users</span><strong class="stat-value"><?= e($userCount) ?></strong><small>Registered accounts</small></article><article class="stat-card"><span class="stat-label">Courses</span><strong class="stat-value"><?= e($courseCount) ?></strong><small>Student courses</small></article><article class="stat-card"><span class="stat-label">Documents</span><strong class="stat-value"><?= e($documentCount) ?></strong><small>Uploaded resources</small></article><article class="stat-card"><span class="stat-label">Quizzes</span><strong class="stat-value"><?= e($quizCount) ?></strong><small>Generated quizzes</small></article></section>
<section class="panel"><div class="section-header"><div><span class="eyebrow">Database view</span><h2>Recent users</h2></div><a href="<?= e(app_url('public/dashboard.php')) ?>">Student view <i data-lucide="arrow-up-right"></i></a></div><div class="list-card"><?php foreach ($recentUsers as $user): ?><div class="list-row"><span class="file-icon">U</span><span class="list-main"><strong><?= e($user['full_name']) ?></strong><small><?= e($user['email']) ?> · <?= e($user['created_at']) ?></small></span><span class="status status-<?= e($user['account_status']) ?>"><?= e($user['role'] ?? 'student') ?></span><?php if ((int) $user['user_id'] !== current_user_id()): ?><div class="row-actions"><form method="post" action="<?= e(app_url('admin/update_user_status.php')) ?>"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= e($user['user_id']) ?>"><input type="hidden" name="account_status" value="<?= $user['account_status'] === 'active' ? 'blocked' : 'active' ?>"><button class="button quiet" type="submit"><?= $user['account_status'] === 'active' ? 'Block' : 'Activate' ?></button></form><form method="post" action="<?= e(app_url('admin/delete_user.php')) ?>" onsubmit="return confirm('Delete this user and all of their courses, documents, quizzes, and study data?');"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= e($user['user_id']) ?>"><button class="button quiet danger" type="submit">Delete</button></form></div><?php endif; ?></div><?php endforeach; ?></div></section>

<?php app_layout_end(); ?>
