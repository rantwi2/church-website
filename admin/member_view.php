<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$isSuperAdmin = ($_SESSION['admin_role'] ?? '') === 'super_admin';
$backUrl = $isSuperAdmin ? 'dashboard.php' : 'department_dashboard.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT m.*, d.name AS department_name
    FROM members m
    LEFT JOIN departments d ON d.id = m.department_id
    WHERE m.id = :id
");
$stmt->execute([':id' => $id]);
$member = $stmt->fetch();

// Department admins may only view members belonging to their own department
if ($member && !$isSuperAdmin && (int)$member['department_id'] !== (int)$_SESSION['department_id']) {
    header('Location: department_dashboard.php?error=' . urlencode('That member is not in your department.'));
    exit;
}

$pageTitle = "Member Profile";
include __DIR__ . '/../includes/header_admin.php';

if (!$member) {
    echo '<div class="panel"><div class="empty-state"><div class="glyph">🚫</div>No member found for that ID.</div>
          <div class="back-links"><a href="' . htmlspecialchars($backUrl) . '" class="btn btn-primary">← Back</a></div></div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
$types = $pdo->query("SELECT id, name FROM contribution_types ORDER BY name")->fetchAll();

// This year's totals per contribution type
$year = date('Y');
$yearStmt = $pdo->prepare("
    SELECT ct.name, COALESCE(SUM(c.amount),0) AS total
    FROM contribution_types ct
    LEFT JOIN contributions c ON c.contribution_type_id = ct.id AND c.member_id = :mid AND YEAR(c.contribution_date) = :year
    GROUP BY ct.id, ct.name
    ORDER BY ct.name
");
$yearStmt->execute([':mid' => $id, ':year' => $year]);
$yearTotals = $yearStmt->fetchAll();

// Full contribution history
$histStmt = $pdo->prepare("
    SELECT c.id, c.amount, c.contribution_date, c.note, ct.name AS type_name
    FROM contributions c
    JOIN contribution_types ct ON ct.id = c.contribution_type_id
    WHERE c.member_id = :mid
    ORDER BY c.contribution_date DESC, c.id DESC
");
$histStmt->execute([':mid' => $id]);
$history = $histStmt->fetchAll();

// Programs / events this member has attended
$attendStmt = $pdo->prepare("
    SELECT p.id, p.name, p.event_date
    FROM attendance a
    JOIN programs p ON p.id = a.program_id
    WHERE a.member_id = :mid
    ORDER BY p.event_date DESC
");
$attendStmt->execute([':mid' => $id]);
$attendance = $attendStmt->fetchAll();

function fmtDate(?string $d): string { return $d ? date('F j, Y', strtotime($d)) : '—'; }
function firstInitial(string $name): string {
    return function_exists('mb_substr') ? mb_substr($name, 0, 1) : substr($name, 0, 1);
}
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Member Profile</h1>
            <div class="sub">Full record and giving history.</div>
        </div>
        <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-outline btn-sm">← Back to Members</a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">✅ Saved successfully.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="view-header">
        <?php if ($member['photo']): ?>
            <img class="profile-photo" src="../<?php echo htmlspecialchars($member['photo']); ?>" alt="<?php echo htmlspecialchars($member['full_name']); ?>">
        <?php else: ?>
            <div class="placeholder-photo"><?php echo htmlspecialchars(firstInitial($member['full_name'])); ?></div>
        <?php endif; ?>
        <div>
            <h2 class="name"><?php echo htmlspecialchars($member['full_name']); ?></h2>
            <div class="id-line">MEMBER ID #<?php echo str_pad($member['id'], 5, '0', STR_PAD_LEFT); ?> · Registered <?php echo fmtDate($member['created_at']); ?></div>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-item"><div class="k">Gender</div><div class="v"><?php echo htmlspecialchars($member['gender']); ?></div></div>
        <div class="detail-item"><div class="k">Date of Birth</div><div class="v"><?php echo fmtDate($member['date_of_birth']); ?></div></div>
        <div class="detail-item"><div class="k">Phone Number</div><div class="v"><?php echo htmlspecialchars($member['phone_number']); ?></div></div>
        <div class="detail-item"><div class="k">Email</div><div class="v"><?php echo htmlspecialchars($member['email'] ?: '—'); ?></div></div>
        <div class="detail-item"><div class="k">Address</div><div class="v"><?php echo htmlspecialchars($member['address'] ?: '—'); ?></div></div>
        <div class="detail-item"><div class="k">Membership Date</div><div class="v"><?php echo fmtDate($member['membership_date']); ?></div></div>
    </div>

    <?php if ($isSuperAdmin): ?>
    <form action="update_member.php" method="POST" class="form-grid" style="border-top:1px solid var(--line); padding-top:1.4rem;">
        <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
        <div class="field">
            <label>Department</label>
            <select name="department_id">
                <option value="">— None —</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo $d['id']; ?>" <?php echo $d['id'] == $member['department_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>Membership Status</label>
            <select name="status">
                <option value="Active" <?php echo $member['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                <option value="Inactive" <?php echo $member['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <div class="field full">
            <button type="submit" class="btn btn-gold btn-sm">Update Department / Status</button>
        </div>
    </form>
    <?php else: ?>
    <div class="detail-item" style="border-top:1px solid var(--line); padding-top:1.4rem;">
        <div class="k">Department</div>
        <div class="v"><?php echo htmlspecialchars($member['department_name'] ?? '—'); ?></div>
    </div>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header">
        <h2><?php echo $year; ?> Giving Summary</h2>
    </div>
    <div class="summary-grid">
        <?php foreach ($yearTotals as $t): ?>
            <div class="summary-card">
                <div class="label"><?php echo htmlspecialchars($t['name']); ?></div>
                <div class="value">GH₵ <?php echo number_format($t['total'], 2); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2>Record a Contribution</h2>
    </div>
    <form action="add_contribution.php" method="POST" class="form-grid">
        <input type="hidden" name="member_id" value="<?php echo $member['id']; ?>">
        <div class="field">
            <label>Contribution Type <span class="required">*</span></label>
            <select name="contribution_type_id" required>
                <?php foreach ($types as $t): ?>
                    <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>Amount (GH₵) <span class="required">*</span></label>
            <input type="number" name="amount" min="0" step="0.01" required>
        </div>
        <div class="field">
            <label>Date <span class="required">*</span></label>
            <input type="date" name="contribution_date" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="field">
            <label>Note (optional)</label>
            <input type="text" name="note" placeholder="e.g. Building fund">
        </div>
        <div class="field full">
            <button type="submit" class="btn btn-primary">+ Add Contribution</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <h2>Contribution History</h2>
        <div class="sub"><?php echo count($history); ?> record(s)</div>
    </div>

    <?php if (!$history): ?>
        <div class="empty-state"><div class="glyph">💳</div>No contributions recorded yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $h): ?>
                    <tr>
                        <td><?php echo fmtDate($h['contribution_date']); ?></td>
                        <td><span class="badge badge-dept"><?php echo htmlspecialchars($h['type_name']); ?></span></td>
                        <td>GH₵ <?php echo number_format($h['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($h['note'] ?: '—'); ?></td>
                        <td>
                            <?php if ($isSuperAdmin): ?>
                            <form action="delete_contribution.php" method="POST" onsubmit="return confirm('Delete this contribution record?');" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                                <input type="hidden" name="member_id" value="<?php echo $member['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="back-links">
        <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-outline">← Back to Members</a>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2>Programs Attended</h2>
        <div class="sub"><?php echo count($attendance); ?> program(s)</div>
    </div>
    <?php if (!$attendance): ?>
        <div class="empty-state"><div class="glyph">🗓️</div>No programs recorded for this member yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead><tr><th>Date</th><th>Program</th></tr></thead>
                <tbody>
                <?php foreach ($attendance as $a): ?>
                    <tr>
                        <td><?php echo date('F j, Y', strtotime($a['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($a['name']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
