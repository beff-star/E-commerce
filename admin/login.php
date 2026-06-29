<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="bg-gray-50 text-gray-900 font-inter">
<section class="min-h-screen bg-gray-50 py-20">
    <div class="container mx-auto px-4 max-w-md">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Admin Login</h1>
            <?php if (!empty($error)): ?>
                <div class="mt-6 rounded-2xl bg-red-100 p-4 text-sm text-red-700"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form action="" method="post" class="mt-8 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Username</label>
                    <input type="text" name="username" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <input type="password" name="password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Login</button>
            </form>
        </div>
    </div>
</section>
</body>
</html>