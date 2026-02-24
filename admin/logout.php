<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';

if (is_admin_logged_in()) {
    audit_log($pdo, 'LOGOUT', 'Admin logout');
}
session_destroy();
redirect(ADMIN_URL . '/login.php');
