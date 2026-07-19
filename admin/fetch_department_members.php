<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

// Department admins only ever see their own department, regardless of any
// department_id passed in — super admins should use fetch_members.php instead.
if (($_SESSION['admin_role'] ?? '') !== 'department_admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Not authorized.']);
    exit;
}

$deptId  = (int)$_SESSION['department_id'];
$name    = trim($_GET['name'] ?? '');
$gender  = trim($_GET['gender'] ?? '');

$sql = "SELECT id, photo, full_name, gender, phone_number, status
        FROM members
        WHERE department_id = :dept";
$params = [':dept' => $deptId];

if ($name !== '') {
    $sql .= " AND full_name LIKE :name";
    $params[':name'] = '%' . $name . '%';
}
if ($gender !== '' && in_array($gender, ['Male', 'Female'], true)) {
    $sql .= " AND gender = :gender";
    $params[':gender'] = $gender;
}

$sql .= " ORDER BY full_name ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['members' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not fetch records.']);
}
