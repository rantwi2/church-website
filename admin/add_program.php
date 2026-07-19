<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$name        = trim($_POST['name'] ?? '');
$eventDate   = trim($_POST['event_date'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '' || $eventDate === '') {
    header('Location: programs.php?error=' . urlencode('Please provide a program name and date.'));
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO programs (name, description, event_date, created_by)
        VALUES (:name, :description, :event_date, :created_by)
    ");
    $stmt->execute([
        ':name'        => $name,
        ':description' => $description !== '' ? $description : null,
        ':event_date'  => $eventDate,
        ':created_by'  => $_SESSION['admin_id'],
    ]);
} catch (PDOException $e) {
    header('Location: programs.php?error=' . urlencode('Could not create the program.'));
    exit;
}

header('Location: programs.php?created=1');
exit;
