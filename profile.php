<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/database/connection.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT full_name, username, email, phone, address FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$profileSuccess = $_SESSION['profile_success'] ?? '';
$passwordSuccess = $_SESSION['password_success'] ?? '';
$profileErrors = $_SESSION['profile_errors'] ?? [];
$passwordErrors = $_SESSION['password_errors'] ?? [];
unset($_SESSION['profile_success'], $_SESSION['password_success'], $_SESSION['profile_errors'], $_SESSION['password_errors']);
?>
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">My Profile</h1>
            <p class="mt-3 text-gray-600">Update your personal information and keep your account secure.</p>
            <?php if (!empty($profileSuccess)): ?>
                <div class="mt-6 rounded-2xl border border-green-100 bg-green-50 px-4 py-4 text-sm text-green-700">
                    <?= htmlspecialchars($profileSuccess) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($passwordSuccess)): ?>
                <div class="mt-6 rounded-2xl border border-green-100 bg-green-50 px-4 py-4 text-sm text-green-700">
                    <?= htmlspecialchars($passwordSuccess) ?>
                </div>
            <?php endif; ?>
            <div class="mt-8 grid gap-8 lg:grid-cols-2">
                <div class="rounded-3xl bg-green-50 p-8">
                    <h2 class="font-semibold text-green-800">Account Details</h2>
                    <?php if (!empty($profileErrors)): ?>
                        <div class="mt-6 rounded-2xl border border-red-100 bg-red-50 px-4 py-4 text-sm text-red-700">
                            <ul class="list-disc space-y-1 pl-5">
                                <?php foreach ($profileErrors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form action="auth/profile_update.php" method="post" class="mt-6 space-y-6">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Full Name</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Email Address</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Phone Number</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Delivery Address</label>
                            <textarea name="address" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" rows="4"><?= htmlspecialchars($user['address']) ?></textarea>
                        </div>
                        <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Save Changes</button>
                    </form>
                </div>
                <div class="rounded-3xl bg-green-50 p-8">
                    <h2 class="font-semibold text-green-800">Change Password</h2>
                    <?php if (!empty($passwordErrors)): ?>
                        <div class="mt-6 rounded-2xl border border-red-100 bg-red-50 px-4 py-4 text-sm text-red-700">
                            <ul class="list-disc space-y-1 pl-5">
                                <?php foreach ($passwordErrors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form action="auth/change_password.php" method="post" class="mt-6 space-y-6">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Current Password</label>
                            <input type="password" name="current_password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">New Password</label>
                            <input type="password" name="new_password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        </div>
                        <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>