<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$products = $pdo->query('SELECT p.id, p.name, p.price, p.stock, p.availability, c.name AS category FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 20')->fetchAll();
?>
<section class="container mx-auto px-4">
    <div class="rounded-3xl bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h1 class="text-3xl font-bold text-green-800">Product Management</h1>
            <a href="#" class="rounded-full bg-green-700 px-6 py-3 text-sm font-semibold text-white hover:bg-green-800">Add New Product</a>
        </div>
        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 text-gray-900">
                    <tr>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Availability</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4"><?= htmlspecialchars($product['name']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($product['category']) ?></td>
                            <td class="px-6 py-4">$<?= number_format($product['price'], 2) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($product['stock']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($product['availability']) ?></td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="text-green-700 hover:underline">Edit</a>
                                <a href="#" class="ml-4 text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>