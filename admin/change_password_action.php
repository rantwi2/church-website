<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

function backWithError(string $msg): void {
    header('Location: change_password.php?error=' . urlencode($msg));
    exit;
}

$current = trim($_POST['current_password'] ?? '');
$new     = trim($_POST['new_password'] ?? '');
$confirm = trim($_POST['confirm_password'] ?? '');

if ($current === '' || $new === '' || $confirm === '') {
    backWithError('Please fill in all fields.');
}
if (strlen($new) < 8) {
    backWithError('New password must be at least 8 characters.');
}
if ($new !== $confirm) {
    backWithError('New password and confirmation do not match.');
}

$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = :id");
$stmt->execute([':id' => $_SESSION['admin_id']]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($current, $admin['password_hash'])) {
    backWithError('Current password is incorrect.');
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
$update = $pdo->prepare("UPDATE admins SET password_hash = :hash WHERE id = :id");
$update->execute([':hash' => $newHash, ':id' => $admin['id']]);

header('Location: change_password.php?saved=1');
exit;
