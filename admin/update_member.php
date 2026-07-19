<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$id           = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$departmentId = trim($_POST['department_id'] ?? '');
$status       = trim($_POST['status'] ?? '');

if ($id <= 0 || !in_array($status, ['Active', 'Inactive'], true)) {
    header("Location: member_view.php?id=$id&error=" . urlencode('Invalid update.'));
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE members SET department_id = :dept, status = :status WHERE id = :id");
    $stmt->execute([
        ':dept'   => $departmentId !== '' ? (int)$departmentId : null,
        ':status' => $status,
        ':id'     => $id,
    ]);
} catch (PDOException $e) {
    header("Location: member_view.php?id=$id&error=" . urlencode('Could not update member.'));
    exit;
}

header("Location: member_view.php?id=$id&saved=1");
exit;
