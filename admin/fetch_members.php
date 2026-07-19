<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$name    = trim($_GET['name'] ?? '');
$deptId  = trim($_GET['department_id'] ?? '');
$status  = trim($_GET['status'] ?? '');
$gender  = trim($_GET['gender'] ?? '');

$sql = "SELECT m.id, m.photo, m.full_name, m.gender, m.phone_number, m.status,
               d.name AS department_name
        FROM members m
        LEFT JOIN departments d ON d.id = m.department_id
        WHERE 1=1";
$params = [];

if ($name !== '') {
    $sql .= " AND m.full_name LIKE :name";
    $params[':name'] = '%' . $name . '%';
}
if ($deptId !== '' && ctype_digit($deptId)) {
    $sql .= " AND m.department_id = :dept";
    $params[':dept'] = (int)$deptId;
}
if ($status !== '' && in_array($status, ['Active', 'Inactive'], true)) {
    $sql .= " AND m.status = :status";
    $params[':status'] = $status;
}
if ($gender !== '' && in_array($gender, ['Male', 'Female'], true)) {
    $sql .= " AND m.gender = :gender";
    $params[':gender'] = $gender;
}

$sql .= " ORDER BY m.full_name ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['members' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not fetch records.']);
}
