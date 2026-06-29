<?php
require_once __DIR__ . '/../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../profile.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['profile_errors'] = ['Invalid request. Please try again.'];
    header('Location: ../profile.php');
    exit;
}

if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

$errors = [];
if (!$fullName || !$username || !$email || !$phone) {
    $errors[] = 'Please complete all required fields.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE (email = :email OR username = :username) AND id != :id LIMIT 1');
    $stmt->execute(['email' => $email, 'username' => $username, 'id' => $userId]);
    if ($stmt->fetch()) {
        $errors[] = 'That email or username is already in use by another account.';
    }
}

if (!empty($errors)) {
    $_SESSION['profile_errors'] = $errors;
    header('Location: ../profile.php');
    exit;
}

$stmt = $pdo->prepare('UPDATE users SET full_name = :full_name, username = :username, email = :email, phone = :phone, address = :address, updated_at = NOW() WHERE id = :id');
$stmt->execute([
    'full_name' => $fullName,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
    'id' => $userId,
]);

$_SESSION['user_name'] = $fullName;
$_SESSION['profile_success'] = 'Your profile has been updated successfully.';
header('Location: ../profile.php');
exit;
