<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$title = trim($_POST['title'] ?? '');
$body  = trim($_POST['body'] ?? '');

if ($title === '' || $body === '') {
    header('Location: announcements.php?error=' . urlencode('Please fill in both title and message.'));
    exit;
}

$stmt = $pdo->prepare("INSERT INTO announcements (title, body, created_by) VALUES (:title, :body, :by)");
$stmt->execute([':title' => $title, ':body' => $body, ':by' => $_SESSION['admin_id']]);

header('Location: announcements.php?done=1');
exit;
