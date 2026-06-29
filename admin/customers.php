<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$customers = $pdo->query('SELECT id, full_name, email, phone, created_at FROM users ORDER BY created_at DESC LIMIT 20')->fetchAll();
?>
<section class="container mx-auto px-4">
    <div class="rounded-3xl bg-white p-8 shadow-soft">
        <h1 class="text-3xl font-bold text-green-800">Customer Management</h1>
        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 text-gray-900">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Joined</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['full_name']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['email']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($customer['phone']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars(date('M j, Y', strtotime($customer['created_at']))) ?></td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>