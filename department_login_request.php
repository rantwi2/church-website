<?php
$pageTitle = "Department Login Request";
require_once __DIR__ . '/config/db.php';
include 'includes/header.php';

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Request a Department Login</h1>
            <div class="sub">For department heads/leaders who want to manage their own department's members and contributions. Requires church office approval before you can log in.</div>
        </div>
        <a href="index.php" class="btn btn-outline btn-sm">← Back to Home</a>
    </div>

    <?php if (isset($_GET['requested']) && $_GET['requested'] === '1'): ?>
        <div class="alert alert-success">
            ✅ Your request has been submitted. You'll be able to log in once the church office approves it.
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="department_login_request_action.php" method="POST">
        <div class="form-grid">
            <div class="field">
                <label>Your Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" required>
            </div>
            <div class="field">
                <label>Phone Number <span class="required">*</span></label>
                <input type="tel" name="phone_number" required>
            </div>
            <div class="field full">
                <label>Department You Lead <span class="required">*</span></label>
                <select name="department_id" required>
                    <option value="">— Select Department —</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Choose a Username <span class="required">*</span></label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="field"></div>
            <div class="field">
                <label>Choose a Password <span class="required">*</span></label>
                <input type="password" name="password" required minlength="8">
                <div class="hint" style="font-size:.78rem;color:var(--text-mute);margin-top:.3rem;">At least 8 characters.</div>
            </div>
            <div class="field">
                <label>Confirm Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" required minlength="8">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Request</button>
            <a href="index.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
