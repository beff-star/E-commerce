<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php
$errors = $_SESSION['register_errors'] ?? [];
$old = $_SESSION['old_register'] ?? [];
unset($_SESSION['register_errors'], $_SESSION['old_register']);
?>
<section class="bg-gray-50 py-20">
    <div class="container mx-auto px-4 max-w-xl">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Create a new account</h1>
            <?php if (!empty($errors)): ?>
                <div class="mb-6 rounded-2xl border border-red-100 bg-red-50 px-4 py-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form action="auth/register.php" method="post" class="mt-8 space-y-6">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Full Name</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <input type="password" name="password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Confirm Password</label>
                    <input type="password" name="confirm_password" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Register</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>