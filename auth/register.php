<?php
require_once __DIR__ . '/../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['register_errors'] = ['Invalid request. Please try again.'];
    header('Location: ../register.php');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$errors = [];
$oldInput = [
    'full_name' => $fullName,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
];

if (!$fullName || !$username || !$email || !$phone || !$password || !$confirmPassword) {
    $errors[] = 'Please fill in all fields.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Provide a valid email address.';
}
if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
}
if (strlen($password) < 8) {
    $errors[] = 'Password should be at least 8 characters.';
}

if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
    $stmt->execute(['email' => $email, 'username' => $username]);
    if ($stmt->fetch()) {
        $errors[] = 'Email or username is already registered.';
    }
}

if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['old_register'] = $oldInput;
    header('Location: ../register.php');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (full_name, username, email, phone, password_hash, created_at) VALUES (:full_name, :username, :email, :phone, :password_hash, NOW())');
$stmt->execute([
    'full_name' => $fullName,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
    'password_hash' => $hashedPassword,
]);

$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['user_name'] = $fullName;
header('Location: ../home.php');
exit;
