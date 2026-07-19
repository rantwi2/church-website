<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$memberId = isset($_POST['member_id']) ? (int)$_POST['member_id'] : 0;
$typeId   = isset($_POST['contribution_type_id']) ? (int)$_POST['contribution_type_id'] : 0;
$amount   = trim($_POST['amount'] ?? '');
$date     = trim($_POST['contribution_date'] ?? '');
$note     = trim($_POST['note'] ?? '');

function backToMember(int $id, ?string $error = null): void {
    $url = "member_view.php?id=$id";
    if ($error) $url .= '&error=' . urlencode($error);
    header("Location: $url");
    exit;
}

if ($memberId <= 0) backToMember($memberId, 'Invalid member.');
if (!is_numeric($amount) || $amount <= 0) backToMember($memberId, 'Please enter a valid amount.');
if ($date === '') backToMember($memberId, 'Please choose a date.');

// Department admins may only record contributions for members in their own department
if (($_SESSION['admin_role'] ?? '') === 'department_admin') {
    $check = $pdo->prepare("SELECT department_id FROM members WHERE id = :id");
    $check->execute([':id' => $memberId]);
    $memberDept = $check->fetchColumn();
    if ($memberDept === false || (int)$memberDept !== (int)$_SESSION['department_id']) {
        header('Location: department_dashboard.php?error=' . urlencode('You can only record contributions for members in your own department.'));
        exit;
    }
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO contributions (member_id, contribution_type_id, amount, contribution_date, note, recorded_by)
        VALUES (:member_id, :type_id, :amount, :date, :note, :recorded_by)
    ");
    $stmt->execute([
        ':member_id'   => $memberId,
        ':type_id'     => $typeId,
        ':amount'      => (float)$amount,
        ':date'        => $date,
        ':note'        => $note !== '' ? $note : null,
        ':recorded_by' => $_SESSION['admin_id'],
    ]);
} catch (PDOException $e) {
    backToMember($memberId, 'Could not save the contribution.');
}

header("Location: member_view.php?id=$memberId&saved=1");
exit;
