<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Site Settings";
include __DIR__ . '/../includes/header_admin.php';

$settings = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$logoPath = $settings['logo_path'] ?? null;
$themeForYear = $settings['theme_for_year'] ?? '';
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Site Settings</h1>
            <div class="sub">Church logo and the theme for the year, shown on the public homepage.</div>
        </div>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">✅ Settings saved.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="update_settings.php" method="POST" enctype="multipart/form-data" class="form-grid">
        <div class="field full">
            <label>Church Logo</label>
            <div class="upload-box">
                <?php if ($logoPath): ?>
                    <img src="../<?php echo htmlspecialchars($logoPath); ?>" alt="Current logo" style="max-height:80px; margin-bottom:.8rem;">
                <?php endif; ?>
                <input type="file" name="logo" accept="image/png, image/jpeg, image/jpg">
                <div class="hint">PNG or JPG, ideally square or wide. Leave empty to keep the current logo.</div>
            </div>
        </div>

        <div class="field full">
            <label>Theme for the Year</label>
            <input type="text" name="theme_for_year" value="<?php echo htmlspecialchars($themeForYear); ?>" placeholder="e.g. Year of Divine Breakthrough">
        </div>

        <div class="field full">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
