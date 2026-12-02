<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
start_session();
unset($_SESSION['is_admin']);
header('Location: /admin/login');
