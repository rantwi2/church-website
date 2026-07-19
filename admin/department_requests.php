<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Department Requests";
include __DIR__ . '/../includes/header_admin.php';

$pending = $pdo->query("
    SELECT a.id, a.username, a.full_name, a.phone_number, a.created_at, d.name AS department_name
    FROM admins a
    LEFT JOIN departments d ON d.id = a.department_id
    WHERE a.role = 'department_admin' AND a.status = 'Pending'
    ORDER BY a.created_at ASC
")->fetchAll();

$existing = $pdo->query("
    SELECT a.id, a.username, a.full_name, a.status, d.name AS department_name
    FROM admins a
    LEFT JOIN departments d ON d.id = a.department_id
    WHERE a.role = 'department_admin' AND a.status != 'Pending'
    ORDER BY a.full_name ASC
")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Department Login Requests</h1>
            <div class="sub">Approve or reject requests from department heads wanting their own login.</div>
        </div>
    </div>

    <?php if (isset($_GET['done'])): ?>
        <div class="alert alert-success">✅ Updated successfully.</div>
    <?php endif; ?>

    <?php if (!$pending): ?>
        <div class="empty-state"><div class="glyph">📭</div>No pending requests right now.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead>
                <tr><th>Name</th><th>Department</th><th>Username</th><th>Phone</th><th>Requested</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($pending as $p): ?>
                    <tr>
                        <td class="name-cell"><?php echo htmlspecialchars($p['full_name']); ?></td>
                        <td><span class="badge badge-dept"><?php echo htmlspecialchars($p['department_name'] ?? '—'); ?></span></td>
                        <td><?php echo htmlspecialchars($p['username']); ?></td>
                        <td><?php echo htmlspecialchars($p['phone_number']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($p['created_at'])); ?></td>
                        <td style="display:flex; gap:.4rem;">
                            <form action="handle_department_request.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                            </form>
                            <form action="handle_department_request.php" method="POST" onsubmit="return confirm('Reject this request?');">
                                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header"><h2>Existing Department Accounts</h2></div>
    <?php if (!$existing): ?>
        <div class="empty-state"><div class="glyph">👥</div>No approved or rejected department accounts yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead><tr><th>Name</th><th>Department</th><th>Username</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($existing as $e): ?>
                    <tr>
                        <td class="name-cell"><?php echo htmlspecialchars($e['full_name']); ?></td>
                        <td><span class="badge badge-dept"><?php echo htmlspecialchars($e['department_name'] ?? '—'); ?></span></td>
                        <td><?php echo htmlspecialchars($e['username']); ?></td>
                        <td><span class="badge <?php echo $e['status'] === 'Approved' ? 'badge-active' : 'badge-inactive'; ?>"><?php echo htmlspecialchars($e['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
