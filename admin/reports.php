<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Reports";
include __DIR__ . '/../includes/header_admin.php';

$year = isset($_GET['year']) && ctype_digit($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

$yearsStmt = $pdo->query("SELECT DISTINCT YEAR(contribution_date) AS y FROM contributions ORDER BY y DESC");
$years = $yearsStmt->fetchAll(PDO::FETCH_COLUMN);
if (!in_array((int)date('Y'), $years, true)) {
    array_unshift($years, (int)date('Y'));
}

$totalsStmt = $pdo->prepare("
    SELECT ct.name, COALESCE(SUM(c.amount),0) AS total, COUNT(c.id) AS count
    FROM contribution_types ct
    LEFT JOIN contributions c ON c.contribution_type_id = ct.id AND YEAR(c.contribution_date) = :year
    GROUP BY ct.id, ct.name
    ORDER BY ct.name
");
$totalsStmt->execute([':year' => $year]);
$totals = $totalsStmt->fetchAll();
$grandTotal = array_sum(array_column($totals, 'total'));

$topStmt = $pdo->prepare("
    SELECT m.id, m.full_name, SUM(c.amount) AS total
    FROM contributions c
    JOIN members m ON m.id = c.member_id
    WHERE YEAR(c.contribution_date) = :year
    GROUP BY m.id, m.full_name
    ORDER BY total DESC
    LIMIT 10
");
$topStmt->execute([':year' => $year]);
$topGivers = $topStmt->fetchAll();

$deptStmt = $pdo->prepare("
    SELECT COALESCE(d.name, 'No Department') AS name, COUNT(DISTINCT m.id) AS member_count
    FROM members m
    LEFT JOIN departments d ON d.id = m.department_id
    GROUP BY d.name
    ORDER BY member_count DESC
");
$deptStmt->execute();
$deptCounts = $deptStmt->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Giving Reports</h1>
            <div class="sub">Annual totals by contribution type.</div>
        </div>
        <form method="GET" style="display:flex; gap:.6rem; align-items:center;">
            <select name="year" onchange="this.form.submit()" style="padding:.5rem .8rem; border:1px solid var(--line); border-radius:6px;">
                <?php foreach ($years as $y): ?>
                    <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="summary-grid">
        <?php foreach ($totals as $t): ?>
            <div class="summary-card">
                <div class="label"><?php echo htmlspecialchars($t['name']); ?> · <?php echo (int)$t['count']; ?> gift(s)</div>
                <div class="value">GH₵ <?php echo number_format($t['total'], 2); ?></div>
            </div>
        <?php endforeach; ?>
        <div class="summary-card" style="border-left-color: var(--wine);">
            <div class="label">Grand Total — <?php echo $year; ?></div>
            <div class="value">GH₵ <?php echo number_format($grandTotal, 2); ?></div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header"><h2>Top Givers — <?php echo $year; ?></h2></div>
    <?php if (!$topGivers): ?>
        <div class="empty-state"><div class="glyph">📊</div>No contributions recorded for <?php echo $year; ?> yet.</div>
    <?php else: ?>
        <div class="ledger-wrap">
            <table class="ledger">
                <thead><tr><th>Member</th><th>Total Given</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($topGivers as $g): ?>
                    <tr>
                        <td class="name-cell"><?php echo htmlspecialchars($g['full_name']); ?></td>
                        <td>GH₵ <?php echo number_format($g['total'], 2); ?></td>
                        <td><a class="btn btn-outline btn-sm" href="member_view.php?id=<?php echo $g['id']; ?>">View →</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-header"><h2>Members by Department</h2></div>
    <div class="ledger-wrap">
        <table class="ledger">
            <thead><tr><th>Department</th><th>Members</th></tr></thead>
            <tbody>
            <?php foreach ($deptCounts as $d): ?>
                <tr><td><?php echo htmlspecialchars($d['name']); ?></td><td><?php echo (int)$d['member_count']; ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
