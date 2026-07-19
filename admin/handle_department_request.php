<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = trim($_POST['action'] ?? '');

if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
    $newStatus = $action === 'approve' ? 'Approved' : 'Rejected';
    $stmt = $pdo->prepare("UPDATE admins SET status = :status WHERE id = :id AND role = 'department_admin'");
    $stmt->execute([':status' => $newStatus, ':id' => $id]);
}

header('Location: department_requests.php?done=1');
exit;
