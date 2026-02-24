<?php
/**
 * Auth middleware - include at top of admin pages
 */
if (!is_admin_logged_in()) {
    redirect(ADMIN_URL . '/login.php');
}
