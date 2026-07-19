<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Change Password";
include __DIR__ . '/../includes/header_admin.php';
?>

<div class="panel login-card">
    <div class="panel-header"><h1>Change Password</h1></div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">✅ Your password has been updated.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="change_password_action.php" method="POST">
        <div class="field" style="margin-bottom:1.1rem;">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
        </div>
        <div class="field" style="margin-bottom:1.1rem;">
            <label>New Password</label>
            <input type="password" name="new_password" required minlength="8">
            <div class="hint" style="font-size:.78rem;color:var(--text-mute);margin-top:.3rem;">At least 8 characters.</div>
        </div>
        <div class="field" style="margin-bottom:1.1rem;">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required minlength="8">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Password</button>
            <a href="dashboard.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
