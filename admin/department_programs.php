<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['admin_role'] ?? '') === 'super_admin') {
    header('Location: programs.php');
    exit;
}

$pageTitle = "Programs";
include __DIR__ . '/../includes/header_admin.php';

$deptId = (int)$_SESSION['department_id'];
$programs = $pdo->prepare("
    SELECT p.id, p.name, p.description, p.event_date,
           (SELECT COUNT(*) FROM attendance a
              JOIN members m ON m.id = a.member_id
              WHERE a.program_id = p.id AND m.department_id = :dept) AS attendee_count
    FROM programs p
    ORDER BY p.event_date DESC
");
$programs->execute([':dept' => $deptId]);
$programs = $programs->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Programs &amp; Events</h1>
            <div class="sub">Mark which of your department's members attended each program.</div>
        </div>
    </div>

    <?php if (!$programs): ?>
        <div class="empty-state"><div class="glyph">🗓️</div>No programs have been created by the church office yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead><tr><th>Date</th><th>Program</th><th>Description</th><th>Your Attendance</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($programs as $p): ?>
                    <tr>
                        <td><?php echo date('F j, Y', strtotime($p['event_date'])); ?></td>
                        <td class="name-cell"><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['description'] ?: '—'); ?></td>
                        <td><span class="badge badge-dept"><?php echo (int)$p['attendee_count']; ?> attended</span></td>
                        <td><a class="btn btn-outline btn-sm" href="program_attendance.php?id=<?php echo $p['id']; ?>">Mark Attendance →</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
