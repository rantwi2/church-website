<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Super admins have their own full dashboard — send them there instead
if (($_SESSION['admin_role'] ?? '') === 'super_admin') {
    header('Location: dashboard.php');
    exit;
}

$deptId = (int)$_SESSION['department_id'];
$deptStmt = $pdo->prepare("SELECT name FROM departments WHERE id = :id");
$deptStmt->execute([':id' => $deptId]);
$deptName = $deptStmt->fetchColumn() ?: 'Your Department';

$pageTitle = $deptName;
include __DIR__ . '/../includes/header_admin.php';

$totalMembers = $pdo->prepare("SELECT COUNT(*) FROM members WHERE department_id = :id");
$totalMembers->execute([':id' => $deptId]);
$totalCount = $totalMembers->fetchColumn();

$year = date('Y');
$yearTotal = $pdo->prepare("
    SELECT COALESCE(SUM(c.amount),0)
    FROM contributions c
    JOIN members m ON m.id = c.member_id
    WHERE m.department_id = :id AND YEAR(c.contribution_date) = :year
");
$yearTotal->execute([':id' => $deptId, ':year' => $year]);
$yearTotalAmount = $yearTotal->fetchColumn();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1><?php echo htmlspecialchars($deptName); ?></h1>
            <div class="sub">Members and contributions for your department.</div>
        </div>
        <a href="../register.php" class="btn btn-primary btn-sm">+ Register New Member</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="stat-row">
        <div class="stat-tile"><div class="num"><?php echo (int)$totalCount; ?></div><div class="lbl">Members</div></div>
        <div class="stat-tile"><div class="num">GH₵ <?php echo number_format($yearTotalAmount, 2); ?></div><div class="lbl"><?php echo $year; ?> Giving</div></div>
    </div>

    <form class="filter-bar" id="filterForm">
        <div class="field">
            <label for="f_name">Search by Name</label>
            <input type="text" id="f_name" name="name" placeholder="e.g. Kwame Asante">
        </div>
        <div class="field">
            <label for="f_gender">Gender</label>
            <select id="f_gender" name="gender">
                <option value="">All</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
    </form>

    <div class="ledger-wrap">
        <table class="ledger">
            <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="6" style="text-align:center; padding:2rem; color:#6e625f;">Loading records…</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
const tableBody = document.getElementById('tableBody');
const filterForm = document.getElementById('filterForm');

function escapeHtml(str){
    if (str === null || str === undefined) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

function renderRows(members){
    if (!members.length) {
        tableBody.innerHTML = `<tr><td colspan="6"><div class="empty-state"><div class="glyph">🗂️</div>No matching members found.</div></td></tr>`;
        return;
    }
    tableBody.innerHTML = members.map(m => {
        const statusClass = m.status === 'Active' ? 'badge-active' : 'badge-inactive';
        const photoCell = m.photo
            ? `<img class="avatar-thumb" src="../${escapeHtml(m.photo)}" alt="${escapeHtml(m.full_name)}">`
            : `<span class="avatar-thumb" style="display:inline-flex;align-items:center;justify-content:center;background:#f3e8c8;color:#6b2737;font-weight:600;">${escapeHtml(m.full_name.charAt(0))}</span>`;
        return `
        <tr>
            <td>${photoCell}</td>
            <td class="name-cell">${escapeHtml(m.full_name)}</td>
            <td>${escapeHtml(m.gender)}</td>
            <td>${escapeHtml(m.phone_number)}</td>
            <td><span class="badge ${statusClass}">${escapeHtml(m.status)}</span></td>
            <td><a class="btn btn-outline btn-sm" href="member_view.php?id=${m.id}">View →</a></td>
        </tr>`;
    }).join('');
}

function loadMembers(){
    const params = new URLSearchParams(new FormData(filterForm));
    tableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:2rem; color:#6e625f;">Loading records…</td></tr>`;
    fetch('fetch_department_members.php?' + params.toString())
        .then(res => res.json())
        .then(data => renderRows(data.members || []))
        .catch(() => { tableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:2rem; color:#a5473d;">Could not load records.</td></tr>`; });
}

let debounceTimer;
filterForm.addEventListener('input', () => { clearTimeout(debounceTimer); debounceTimer = setTimeout(loadMembers, 300); });
filterForm.addEventListener('change', loadMembers);

loadMembers();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
