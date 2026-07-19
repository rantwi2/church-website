<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$settings = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$logoPath = $settings['logo_path'] ?? null;
$themeForYear = $settings['theme_for_year'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Grace Assemblies of God, Anhwiaso' : 'Grace Assemblies of God, Anhwiaso'; ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-inner">
        <a href="index.php" class="brand">
            <?php if ($logoPath): ?>
                <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="Church logo" class="brand-logo">
            <?php else: ?>
                ✝
            <?php endif; ?>
            Grace Assemblies of God <span>· Anhwiaso</span>
        </a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Church Office Login</a>
        </div>
    </div>
</nav>
<main class="page-wrap">
