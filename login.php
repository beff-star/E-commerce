<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php
$loginError = $_SESSION['login_error'] ?? '';
$oldEmail = $_SESSION['old_login_email'] ?? '';
unset($_SESSION['login_error'], $_SESSION['old_login_email']);
?>
<section class="bg-gray-50 py-20">
    <div class="container mx-auto px-4 max-w-xl">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Login to your account</h1>
            <?php if (!empty($loginError)): ?>
                <div class="mb-6 rounded-2xl border border-red-100 bg-red-50 px-4 py-4 text-sm text-red-700">
                    <?= htmlspecialchars($loginError) ?>
                </div>
            <?php endif; ?>
            <form action="auth/login.php" method="post" class="mt-8 space-y-6">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($oldEmail) ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <input type="password" name="password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-600">
                    <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#" class="text-green-700 hover:underline">Forgot Password?</a>
                </div>
                <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Login</button>
            </form>
            <p class="mt-6 text-sm text-gray-600">Don’t have an account? <a href="register.php" class="font-semibold text-green-700 hover:underline">Register now</a>.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>