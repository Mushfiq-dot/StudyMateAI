<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    audit_log('login', 'system', null, 'Administrator logged out.');
}

clear_auth_session();
redirect('public/admin/login.php');
