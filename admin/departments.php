<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Departments";
include __DIR__ . '/../includes/header_admin.php';

$departments = $pdo->query("
    SELECT d.id, d.name, d.description,
           (SELECT COUNT(*) FROM members m WHERE m.department_id = d.id) AS member_count,
           (SELECT COUNT(*) FROM admins a WHERE a.department_id = d.id AND a.role = 'department_admin') AS admin_count
    FROM departments d
    ORDER BY d.name
")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Departments</h1>
            <div class="sub">Add, rename, or remove departments. Members and department logins are assigned to these.</div>
        </div>
    </div>

    <?php if (isset($_GET['done'])): ?>
        <div class="alert alert-success">✅ Done.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="add_department.php" method="POST" class="form-grid">
        <div class="field">
            <label>Department Name <span class="required">*</span></label>
            <input type="text" name="name" required placeholder="e.g. Media Team">
        </div>
        <div class="field">
            <label>Description (optional)</label>
            <input type="text" name="description" placeholder="Short note">
        </div>
        <div class="field full">
            <button type="submit" class="btn btn-primary">+ Add Department</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header"><h2>All Departments</h2></div>
    <div class="ledger-wrap">
        <table class="ledger">
            <thead><tr><th>Name</th><th>Description</th><th>Members</th><th>Dept. Logins</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($departments as $d): ?>
                <tr>
                    <td class="name-cell">
                        <form action="update_department.php" method="POST" style="display:flex; gap:.4rem; align-items:center;">
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            <input type="text" name="name" value="<?php echo htmlspecialchars($d['name']); ?>" style="padding:.35rem .5rem; border:1px solid var(--line); border-radius:6px; width:140px;">
                    </td>
                    <td>
                            <input type="text" name="description" value="<?php echo htmlspecialchars($d['description'] ?? ''); ?>" style="padding:.35rem .5rem; border:1px solid var(--line); border-radius:6px; width:100%;">
                    </td>
                    <td><?php echo (int)$d['member_count']; ?></td>
                    <td><?php echo (int)$d['admin_count']; ?></td>
                    <td style="display:flex; gap:.4rem;">
                            <button type="submit" class="btn btn-gold btn-sm">Save</button>
                        </form>
                        <form action="delete_department.php" method="POST" onsubmit="return confirm('Delete this department? Members assigned to it will become unassigned.');">
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
