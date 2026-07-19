<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Members";
include __DIR__ . '/../includes/header_admin.php';

$totalMembers = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$activeMembers = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'")->fetchColumn();
$year = date('Y');
$yearTotal = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM contributions WHERE YEAR(contribution_date) = :year");
$yearTotal->execute([':year' => $year]);
$yearTotalAmount = $yearTotal->fetchColumn();
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Membership Register</h1>
            <div class="sub">All registered members of Grace Assemblies of God, Anhwiaso.</div>
        </div>
        <a href="../register.php" class="btn btn-primary btn-sm">+ Register New Member</a>
    </div>

    <div class="stat-row">
        <div class="stat-tile"><div class="num"><?php echo (int)$totalMembers; ?></div><div class="lbl">Total Members</div></div>
        <div class="stat-tile"><div class="num"><?php echo (int)$activeMembers; ?></div><div class="lbl">Active Members</div></div>
        <div class="stat-tile"><div class="num">GH₵ <?php echo number_format($yearTotalAmount, 2); ?></div><div class="lbl"><?php echo $year; ?> Total Giving</div></div>
    </div>

    <form class="filter-bar" id="filterForm">
        <div class="field">
            <label for="f_name">Search by Name</label>
            <input type="text" id="f_name" name="name" placeholder="e.g. Kwame Asante">
        </div>
        <div class="field">
            <label for="f_dept">Department</label>
            <select id="f_dept" name="department_id">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="f_status">Status</label>
            <select id="f_status" name="status">
                <option value="">All</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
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
                <th>Department</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td colspan="7" style="text-align:center; padding:2rem; color:#6e625f;">Loading records…</td></tr>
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
        tableBody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><div class="glyph">🗂️</div>No matching members found.</div></td></tr>`;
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
            <td>${m.department_name ? `<span class="badge badge-dept">${escapeHtml(m.department_name)}</span>` : '—'}</td>
            <td><span class="badge ${statusClass}">${escapeHtml(m.status)}</span></td>
            <td><a class="btn btn-outline btn-sm" href="member_view.php?id=${m.id}">View →</a></td>
        </tr>`;
    }).join('');
}

function loadMembers(){
    const params = new URLSearchParams(new FormData(filterForm));
    tableBody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:2rem; color:#6e625f;">Loading records…</td></tr>`;
    fetch('fetch_members.php?' + params.toString())
        .then(res => res.json())
        .then(data => renderRows(data.members || []))
        .catch(() => { tableBody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:2rem; color:#a5473d;">Could not load records.</td></tr>`; });
}

let debounceTimer;
filterForm.addEventListener('input', () => { clearTimeout(debounceTimer); debounceTimer = setTimeout(loadMembers, 300); });
filterForm.addEventListener('change', loadMembers);

loadMembers();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
