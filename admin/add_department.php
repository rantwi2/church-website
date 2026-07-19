<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '') {
    header('Location: departments.php?error=' . urlencode('Please enter a department name.'));
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO departments (name, description) VALUES (:name, :description)");
    $stmt->execute([
        ':name' => $name,
        ':description' => $description !== '' ? $description : null,
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        header('Location: departments.php?error=' . urlencode('A department with that name already exists.'));
    } else {
        header('Location: departments.php?error=' . urlencode('Could not add the department.'));
    }
    exit;
}

header('Location: departments.php?done=1');
exit;
