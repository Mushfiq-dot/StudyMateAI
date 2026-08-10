<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    redirect('public/dashboard.php');
}

redirect('public/login.php');
