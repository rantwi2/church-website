<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$memberId = isset($_POST['member_id']) ? (int)$_POST['member_id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM contributions WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: member_view.php?id=$memberId&saved=1");
exit;
