<?php
require_once __DIR__ . '/../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../profile.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['password_errors'] = ['Invalid request. Please try again.'];
    header('Location: ../profile.php');
    exit;
}

if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$currentPassword = $_POST['current_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$errors = [];
if (!$currentPassword || !$newPassword || !$confirmPassword) {
    $errors[] = 'Please fill in all password fields.';
}
if ($newPassword !== $confirmPassword) {
    $errors[] = 'New passwords do not match.';
}
if (strlen($newPassword) < 8) {
    $errors[] = 'New password must be at least 8 characters.';
}

if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
        $errors[] = 'Current password is incorrect.';
    }
}

if (!empty($errors)) {
    $_SESSION['password_errors'] = $errors;
    header('Location: ../profile.php');
    exit;
}

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id');
$stmt->execute(['password_hash' => $hashedPassword, 'id' => $userId]);

$_SESSION['password_success'] = 'Your password has been changed successfully.';
header('Location: ../profile.php');
exit;
