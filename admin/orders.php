<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$orders = $pdo->query('SELECT o.id, o.order_number, u.full_name, o.total_amount, o.status, o.created_at FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 20')->fetchAll();
?>
<section class="container mx-auto px-4">
    <div class="rounded-3xl bg-white p-8 shadow-soft">
        <h1 class="text-3xl font-bold text-green-800">Order Management</h1>
        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 text-gray-900">
                    <tr>
                        <th class="px-6 py-4">Order</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4"><?= htmlspecialchars($order['order_number']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($order['full_name']) ?></td>
                            <td class="px-6 py-4">$<?= number_format($order['total_amount'], 2) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($order['status']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars(date('M j, Y', strtotime($order['created_at']))) ?></td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="text-green-700 hover:underline">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>