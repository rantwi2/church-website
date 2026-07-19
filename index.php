<?php
$pageTitle = "Home";
include 'includes/header.php';

// $pdo, $settings, $themeForYear are already available from header.php
$announcements = $pdo->query("
    SELECT title, body, created_at
    FROM announcements
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll();
?>

<section class="hero">
    <span class="eyebrow">Grace Assemblies of God · Anhwiaso</span>
    <h1>Welcome to our church family register</h1>
    <?php if (!empty($themeForYear)): ?>
        <p style="font-family:'Playfair Display', serif; font-size:1.1rem; color:var(--gold); font-weight:600; margin-top:-.4rem;">
            "<?php echo htmlspecialchars($themeForYear); ?>"
        </p>
    <?php endif; ?>
    <p class="lede">
        Register as a member of the church, and the church office keeps a record of
        your details, department, and contributions — tithes, welfare offering,
        special offering, and other giving — all in one place.
    </p>
    <div class="hero-actions">
        <a href="register.php" class="btn btn-primary">Register as a Member →</a>
        <a href="login.php" class="btn btn-outline">Church Office Login</a>
    </div>
    <p style="margin-top:1rem; font-size:.85rem;">
        <a href="department_login_request.php">Department Head? Request a department login →</a>
    </p>

    <div class="info-strip">
        <div class="info-card">
            <h3>📋 Membership Register</h3>
            <p>Every member's bio-data and department is kept on record by the church office.</p>
        </div>
        <div class="info-card">
            <h3>💰 Giving Records</h3>
            <p>Tithes, welfare offering, special offering, and other contributions are tracked per member, per year.</p>
        </div>
        <div class="info-card">
            <h3>⛪ Departments</h3>
            <p>Members can belong to a department — Welfare, Youth, Women, Men, The Wise, Children, and more.</p>
        </div>
    </div>
</section>

<?php if ($announcements): ?>
<section class="panel" style="margin-top:2rem;">
    <div class="panel-header"><h2>📢 Announcements</h2></div>
    <?php foreach ($announcements as $a): ?>
        <div style="border-bottom:1px solid var(--line); padding:1rem 0;">
            <div style="font-weight:600; color:var(--wine); font-family:'Playfair Display', serif; font-size:1.05rem;">
                <?php echo htmlspecialchars($a['title']); ?>
            </div>
            <div style="font-size:.9rem; color:var(--text-mute); margin:.4rem 0;">
                <?php echo nl2br(htmlspecialchars($a['body'])); ?>
            </div>
            <div style="font-size:.74rem; color:var(--text-mute); font-family:'IBM Plex Mono', monospace;">
                <?php echo date('F j, Y', strtotime($a['created_at'])); ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
