<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$themeForYear = trim($_POST['theme_for_year'] ?? '');

// Save theme for the year
$stmt = $pdo->prepare("
    INSERT INTO site_settings (setting_key, setting_value) VALUES ('theme_for_year', :val1)
    ON DUPLICATE KEY UPDATE setting_value = :val2
");
$stmt->execute([
    ':val1' => $themeForYear !== '' ? $themeForYear : null,
    ':val2' => $themeForYear !== '' ? $themeForYear : null,
]);

// Handle logo upload, if a new file was provided
if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/jpg' => 'jpg'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['logo']['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedTypes[$mime])) {
        header('Location: settings.php?error=' . urlencode('Logo must be a JPG or PNG file.'));
        exit;
    }
    if ($_FILES['logo']['size'] > 3 * 1024 * 1024) {
        header('Location: settings.php?error=' . urlencode('Logo file must be smaller than 3MB.'));
        exit;
    }

    $uploadDir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $fileName = 'logo_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$mime];

    if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $fileName)) {
        $logoPath = 'assets/uploads/' . $fileName;

        // Remove the old logo file, if any, to avoid piling up unused uploads
        $old = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'logo_path'")->fetchColumn();
        if ($old && file_exists(__DIR__ . '/../' . $old)) {
            unlink(__DIR__ . '/../' . $old);
        }

        $logoStmt = $pdo->prepare("
            INSERT INTO site_settings (setting_key, setting_value) VALUES ('logo_path', :val1)
            ON DUPLICATE KEY UPDATE setting_value = :val2
        ");
        $logoStmt->execute([':val1' => $logoPath, ':val2' => $logoPath]);
    } else {
        header('Location: settings.php?error=' . urlencode('Could not upload the logo. Please try again.'));
        exit;
    }
}

header('Location: settings.php?saved=1');
exit;
