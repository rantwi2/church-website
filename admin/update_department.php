<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($id <= 0 || $name === '') {
    header('Location: departments.php?error=' . urlencode('Please enter a department name.'));
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE departments SET name = :name, description = :description WHERE id = :id");
    $stmt->execute([
        ':name' => $name,
        ':description' => $description !== '' ? $description : null,
        ':id' => $id,
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        header('Location: departments.php?error=' . urlencode('A department with that name already exists.'));
    } else {
        header('Location: departments.php?error=' . urlencode('Could not update the department.'));
    }
    exit;
}

header('Location: departments.php?done=1');
exit;
