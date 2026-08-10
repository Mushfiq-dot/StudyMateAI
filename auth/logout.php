<?php

require_once __DIR__ . '/../includes/bootstrap.php';

clear_auth_session();
redirect('public/login.php');
