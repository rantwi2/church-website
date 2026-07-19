<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Programs";
include __DIR__ . '/../includes/header_admin.php';

$programs = $pdo->query("
    SELECT p.id, p.name, p.description, p.event_date,
           (SELECT COUNT(*) FROM attendance a WHERE a.program_id = p.id) AS attendee_count
    FROM programs p
    ORDER BY p.event_date DESC
")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Programs &amp; Events</h1>
            <div class="sub">Create a program, then mark which members attended.</div>
        </div>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success">✅ Program created.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="add_program.php" method="POST" class="form-grid">
        <div class="field">
            <label>Program Name <span class="required">*</span></label>
            <input type="text" name="name" required placeholder="e.g. Sunday Service, Revival Crusade">
        </div>
        <div class="field">
            <label>Date <span class="required">*</span></label>
            <input type="date" name="event_date" required value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="field full">
            <label>Description (optional)</label>
            <input type="text" name="description" placeholder="Short note about the program">
        </div>
        <div class="field full">
            <button type="submit" class="btn btn-primary">+ Create Program</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header"><h2>All Programs</h2></div>
    <?php if (!$programs): ?>
        <div class="empty-state"><div class="glyph">🗓️</div>No programs created yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead><tr><th>Date</th><th>Program</th><th>Description</th><th>Attendance</th><th>Action</th></tr></thead>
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
