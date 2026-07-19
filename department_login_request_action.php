<?php
require_once __DIR__ . '/config/db.php';

function redirectWithError(string $msg): void {
    header('Location: department_login_request.php?error=' . urlencode($msg));
    exit;
}

$fullName    = trim($_POST['full_name'] ?? '');
$phone       = trim($_POST['phone_number'] ?? '');
$departmentId = trim($_POST['department_id'] ?? '');
$username    = trim($_POST['username'] ?? '');
$password    = trim($_POST['password'] ?? '');
$confirm     = trim($_POST['confirm_password'] ?? '');

if ($fullName === '' || $phone === '' || $departmentId === '' || $username === '' || $password === '') {
    redirectWithError('Please fill in all required fields.');
}
if (strlen($password) < 8) {
    redirectWithError('Password must be at least 8 characters.');
}
if ($password !== $confirm) {
    redirectWithError('Password and confirmation do not match.');
}
if (!ctype_digit($departmentId)) {
    redirectWithError('Please select a valid department.');
}

// Username must be unique
$check = $pdo->prepare("SELECT id FROM admins WHERE username = :u");
$check->execute([':u' => $username]);
if ($check->fetch()) {
    redirectWithError('That username is already taken. Please choose another.');
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO admins (username, password_hash, full_name, role, department_id, status, phone_number)
        VALUES (:username, :hash, :full_name, 'department_admin', :dept, 'Pending', :phone)
    ");
    $stmt->execute([
        ':username'  => $username,
        ':hash'      => password_hash($password, PASSWORD_DEFAULT),
        ':full_name' => $fullName,
        ':dept'      => (int)$departmentId,
        ':phone'     => $phone,
    ]);
} catch (PDOException $e) {
    redirectWithError('Could not submit your request. Please try again.');
}

header('Location: department_login_request.php?requested=1');
exit;
