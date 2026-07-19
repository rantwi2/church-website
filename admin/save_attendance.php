<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'super_admin';
$programId = isset($_POST['program_id']) ? (int)$_POST['program_id'] : 0;
$checkedIds = array_map('intval', $_POST['attendees'] ?? []);

if ($programId <= 0) {
    header('Location: programs.php?error=' . urlencode('Invalid program.'));
    exit;
}

// Determine the set of members this admin is allowed to affect
if ($isSuperAdmin) {
    $scopeStmt = $pdo->query("SELECT id FROM members");
} else {
    $deptId = (int)$_SESSION['department_id'];
    $scopeStmt = $pdo->prepare("SELECT id FROM members WHERE department_id = :dept");
    $scopeStmt->execute([':dept' => $deptId]);
}
$scopedMemberIds = array_map('intval', $scopeStmt->fetchAll(PDO::FETCH_COLUMN));

$checkedInScope = array_intersect($checkedIds, $scopedMemberIds);

try {
    $pdo->beginTransaction();

    // Remove attendance (within scope) for anyone unchecked
    if ($scopedMemberIds) {
        $placeholders = implode(',', array_fill(0, count($scopedMemberIds), '?'));
        $deleteStmt = $pdo->prepare("
            DELETE FROM attendance
            WHERE program_id = ? AND member_id IN ($placeholders)
        ");
        $deleteStmt->execute(array_merge([$programId], $scopedMemberIds));
    }

    // Re-insert attendance for anyone checked
    $insertStmt = $pdo->prepare("
        INSERT INTO attendance (program_id, member_id, recorded_by)
        VALUES (:program_id, :member_id, :recorded_by)
    ");
    foreach ($checkedInScope as $memberId) {
        $insertStmt->execute([
            ':program_id'  => $programId,
            ':member_id'   => $memberId,
            ':recorded_by' => $_SESSION['admin_id'],
        ]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: program_attendance.php?id=$programId&error=" . urlencode('Could not save attendance.'));
    exit;
}

header("Location: program_attendance.php?id=$programId&saved=1");
exit;
