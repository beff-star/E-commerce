<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$categories = $pdo->query('SELECT id, name, slug, created_at FROM categories ORDER BY created_at DESC')->fetchAll();
?>
<section class="container mx-auto px-4">
    <div class="rounded-3xl bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h1 class="text-3xl font-bold text-green-800">Category Management</h1>
            <a href="#" class="rounded-full bg-green-700 px-6 py-3 text-sm font-semibold text-white hover:bg-green-800">Add New Category</a>
        </div>
        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b border-gray-200 text-gray-900">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Created</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4"><?= htmlspecialchars($category['name']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($category['slug']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars(date('M j, Y', strtotime($category['created_at']))) ?></td>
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