<?php
require_once __DIR__ . '/config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: login.php?error=' . urlencode('Please enter both username and password.'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username");
$stmt->execute([':username' => $username]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($password, $admin['password_hash'])) {
    header('Location: login.php?error=' . urlencode('Incorrect username or password.'));
    exit;
}

if ($admin['role'] === 'department_admin') {
    if ($admin['status'] === 'Pending') {
        header('Location: login.php?error=' . urlencode('Your department account is still awaiting admin approval.'));
        exit;
    }
    if ($admin['status'] === 'Rejected') {
        header('Location: login.php?error=' . urlencode('Your department account request was not approved. Please contact the church office.'));
        exit;
    }
}

$_SESSION['admin_id']      = $admin['id'];
$_SESSION['admin_name']    = $admin['full_name'];
$_SESSION['admin_role']    = $admin['role'];
$_SESSION['department_id'] = $admin['department_id'];

if ($admin['role'] === 'super_admin') {
    header('Location: admin/dashboard.php');
} else {
    header('Location: admin/department_dashboard.php');
}
exit;
