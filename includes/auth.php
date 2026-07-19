<?php
/**
 * Include this at the very top of any admin-only page.
 * Redirects to the login page if no admin is logged in.
 * Works for both super_admin and approved department_admin accounts.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
