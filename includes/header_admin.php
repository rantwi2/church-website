<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Church Office' : 'Church Office'; ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
$isSuperAdminNav = ($_SESSION['admin_role'] ?? '') === 'super_admin';
$homeLink = $isSuperAdminNav ? 'dashboard.php' : 'department_dashboard.php';
$pendingCount = 0;
if ($isSuperAdminNav && isset($pdo)) {
    $pendingCount = (int)$pdo->query("SELECT COUNT(*) FROM admins WHERE role='department_admin' AND status='Pending'")->fetchColumn();
}
?>
<nav class="navbar navbar-admin">
    <div class="nav-inner">
        <a href="<?php echo $homeLink; ?>" class="brand">✝ Church Office</a>
        <div class="nav-links">
            <?php if ($isSuperAdminNav): ?>
                <a href="dashboard.php">Members</a>
                <a href="departments.php">Departments</a>
                <a href="programs.php">Programs</a>
                <a href="announcements.php">Announcements</a>
                <a href="reports.php">Reports</a>
                <a href="department_requests.php">Department Requests<?php echo $pendingCount > 0 ? " ($pendingCount)" : ''; ?></a>
                <a href="settings.php">Settings</a>
            <?php else: ?>
                <a href="department_dashboard.php">My Department</a>
                <a href="department_programs.php">Programs</a>
            <?php endif; ?>
            <span class="admin-name">👤 <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
            <a href="change_password.php">Change Password</a>
            <a href="logout.php" class="logout-link">Log Out</a>
        </div>
    </div>
</nav>
<main class="page-wrap">
