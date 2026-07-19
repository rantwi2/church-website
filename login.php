<?php
$pageTitle = "Church Office Login";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}
include 'includes/header.php';
?>

<div class="panel login-card">
    <div class="panel-header">
        <h1>Church Office Login</h1>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="login_action.php" method="POST">
        <div class="field" style="margin-bottom:1.1rem;">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
        </div>
        <div class="field" style="margin-bottom:1.1rem;">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Log In</button>
        </div>
    </form>
    <p style="margin-top:1.2rem; font-size:.82rem; text-align:center;">
        Department head without a login? <a href="department_login_request.php">Request one here →</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>
