<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header('Location: departments.php?error=' . urlencode('Invalid department.'));
    exit;
}

// Block deletion if a department admin account is still tied to this department —
// deleting it would leave their login pointing at nothing.
$check = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE department_id = :id AND role = 'department_admin'");
$check->execute([':id' => $id]);
if ($check->fetchColumn() > 0) {
    header('Location: departments.php?error=' . urlencode('This department still has a department login assigned to it. Remove that account first, or reassign it, before deleting.'));
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = :id");
    $stmt->execute([':id' => $id]);
} catch (PDOException $e) {
    header('Location: departments.php?error=' . urlencode('Could not delete the department.'));
    exit;
}

header('Location: departments.php?done=1');
exit;
