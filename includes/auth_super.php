<?php
/**
 * Include this at the very top of any SUPER-ADMIN-only page
 * (church-wide member register, reports, approving department accounts).
 * Department admins are redirected to their own department dashboard.
 */
require_once __DIR__ . '/auth.php';

if (($_SESSION['admin_role'] ?? '') !== 'super_admin') {
    header('Location: department_dashboard.php');
    exit;
}
