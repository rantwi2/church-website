<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'super_admin';
$backUrl = $isSuperAdmin ? 'programs.php' : 'department_dashboard.php';

$programId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$progStmt = $pdo->prepare("SELECT * FROM programs WHERE id = :id");
$progStmt->execute([':id' => $programId]);
$program = $progStmt->fetch();

$pageTitle = "Mark Attendance";
include __DIR__ . '/../includes/header_admin.php';

if (!$program) {
    echo '<div class="panel"><div class="empty-state"><div class="glyph">🚫</div>Program not found.</div>
          <div class="back-links"><a href="' . htmlspecialchars($backUrl) . '" class="btn btn-primary">← Back</a></div></div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Build the member list: super admin sees everyone, department admin sees only their own department
if ($isSuperAdmin) {
    $memberStmt = $pdo->prepare("
        SELECT m.id, m.full_name, d.name AS department_name,
               (SELECT COUNT(*) FROM attendance a WHERE a.program_id = :pid AND a.member_id = m.id) AS attended
        FROM members m
        LEFT JOIN departments d ON d.id = m.department_id
        ORDER BY m.full_name ASC
    ");
    $memberStmt->execute([':pid' => $programId]);
} else {
    $deptId = (int)$_SESSION['department_id'];
    $memberStmt = $pdo->prepare("
        SELECT m.id, m.full_name, d.name AS department_name,
               (SELECT COUNT(*) FROM attendance a WHERE a.program_id = :pid AND a.member_id = m.id) AS attended
        FROM members m
        LEFT JOIN departments d ON d.id = m.department_id
        WHERE m.department_id = :dept
        ORDER BY m.full_name ASC
    ");
    $memberStmt->execute([':pid' => $programId, ':dept' => $deptId]);
}
$members = $memberStmt->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1><?php echo htmlspecialchars($program['name']); ?></h1>
            <div class="sub"><?php echo date('F j, Y', strtotime($program['event_date'])); ?><?php echo $program['description'] ? ' · ' . htmlspecialchars($program['description']) : ''; ?></div>
        </div>
        <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-outline btn-sm">← Back</a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">✅ Attendance saved.</div>
    <?php endif; ?>

    <?php if (!$members): ?>
        <div class="empty-state"><div class="glyph">👥</div>No members to mark attendance for yet.</div>
    <?php else: ?>
        <form action="save_attendance.php" method="POST">
            <input type="hidden" name="program_id" value="<?php echo $program['id']; ?>">
            <div class="ledger-wrap">
                <table class="ledger">
                    <thead>
                    <tr>
                        <th style="width:40px;">Present</th>
                        <th>Name</th>
                        <?php if ($isSuperAdmin): ?><th>Department</th><?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td><input type="checkbox" name="attendees[]" value="<?php echo $m['id']; ?>" <?php echo $m['attended'] ? 'checked' : ''; ?> style="width:18px;height:18px;"></td>
                            <td class="name-cell"><?php echo htmlspecialchars($m['full_name']); ?></td>
                            <?php if ($isSuperAdmin): ?><td><?php echo htmlspecialchars($m['department_name'] ?? '—'); ?></td><?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Attendance</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
