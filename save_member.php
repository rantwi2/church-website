<?php
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

function redirectWithError(string $msg): void {
    header('Location: register.php?error=' . urlencode($msg));
    exit;
}

$fullName    = trim($_POST['full_name'] ?? '');
$gender      = trim($_POST['gender'] ?? '');
$dob         = trim($_POST['date_of_birth'] ?? '');
$phone       = trim($_POST['phone_number'] ?? '');
$email       = trim($_POST['email'] ?? '');
$membershipDate = trim($_POST['membership_date'] ?? '');
$address     = trim($_POST['address'] ?? '');
$departmentId = trim($_POST['department_id'] ?? '');

if ($fullName === '' || $gender === '' || $phone === '') {
    redirectWithError('Please fill in your name, gender, and phone number.');
}
if (!in_array($gender, ['Male', 'Female'], true)) {
    redirectWithError('Please select a valid gender.');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithError('Please provide a valid email address, or leave it blank.');
}

$photoPath = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/jpg' => 'jpg'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
    finfo_close($finfo);

    if (isset($allowedTypes[$mime]) && $_FILES['photo']['size'] <= 3 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/assets/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $fileName = 'member_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$mime];
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName)) {
            $photoPath = 'assets/uploads/' . $fileName;
        }
    }
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO members
            (photo, full_name, gender, date_of_birth, phone_number, email, address,
             department_id, membership_date, status)
        VALUES
            (:photo, :full_name, :gender, :date_of_birth, :phone_number, :email, :address,
             :department_id, :membership_date, 'Active')
    ");
    $stmt->execute([
        ':photo'           => $photoPath,
        ':full_name'       => $fullName,
        ':gender'          => $gender,
        ':date_of_birth'   => $dob !== '' ? $dob : null,
        ':phone_number'    => $phone,
        ':email'           => $email !== '' ? $email : null,
        ':address'         => $address !== '' ? $address : null,
        ':department_id'   => $departmentId !== '' ? (int)$departmentId : null,
        ':membership_date' => $membershipDate !== '' ? $membershipDate : null,
    ]);
} catch (PDOException $e) {
    redirectWithError('Could not save your registration. Please try again.');
}

header('Location: register.php?registered=1');
exit;
