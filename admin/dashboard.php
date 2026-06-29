<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalProducts = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalOrders = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$revenue = $pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM orders')->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$lowStock = $pdo->query('SELECT COUNT(*) FROM products WHERE stock < 5')->fetchColumn();
?>
<section class="container mx-auto px-4">
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Total Users</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900"><?= $totalUsers ?></p>
        </div>
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Products</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900"><?= $totalProducts ?></p>
        </div>
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Orders</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900"><?= $totalOrders ?></p>
        </div>
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Revenue</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900">$<?= number_format($revenue, 2) ?></p>
        </div>
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Pending Orders</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900"><?= $pendingOrders ?></p>
        </div>
        <div class="rounded-3xl bg-white p-8 shadow-soft">
            <h2 class="text-xl font-semibold text-green-800">Low Stock Alerts</h2>
            <p class="mt-4 text-4xl font-bold text-gray-900"><?= $lowStock ?></p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>