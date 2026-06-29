<?php
$pageTitle = 'Shop | Golden Eggs & Chicks Farm';
$pageDescription = 'Shop fresh eggs, fertilized eggs, chicks, feed, and poultry equipment with filters, categories, and live product listings.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/database/connection.php';

$search = trim($_GET['search'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');

$categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name')->fetchAll();

$sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id';
$where = [];
$params = [];

if ($search) {
    $where[] = '(p.name LIKE :search OR p.short_description LIKE :search OR c.name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($selectedCategory) {
    $where[] = 'c.slug = :category';
    $params['category'] = $selectedCategory;
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY p.created_at DESC LIMIT 36';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<section class="bg-[#F8F9FA] py-16">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">Shop</span>
                    <h1 class="mt-4 text-4xl font-bold text-green-900">Find the perfect farm essentials</h1>
                    <p class="mt-4 text-gray-600">Browse categories, filter by product type, and shop top poultry picks in one place.</p>
                </div>
                <form class="flex w-full max-w-md items-center gap-3 rounded-full border border-gray-200 bg-gray-50 px-4 py-3" action="shop.php" method="get">
                    <input type="search" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search products" class="w-full bg-transparent text-sm text-gray-700 outline-none" />
                    <?php if ($selectedCategory): ?>
                        <input type="hidden" name="category" value="<?= htmlspecialchars($selectedCategory) ?>">
                    <?php endif; ?>
                    <button class="rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white hover:bg-[#23622a]">Search</button>
                </form>
            </div>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-12">
    <div class="grid gap-10 lg:grid-cols-4">
        <aside class="space-y-8 rounded-3xl bg-white p-8 shadow-soft">
            <div>
                <h2 class="text-lg font-semibold text-green-800">Filter by Category</h2>
                <ul class="mt-6 space-y-3 text-gray-600">
                    <li><a href="shop.php" class="block rounded-2xl px-4 py-2 <?= $selectedCategory === '' ? 'bg-primary/10 text-primary' : 'hover:text-primary' ?>">All Products</a></li>
                    <?php foreach ($categories as $category): ?>
                        <li>
                            <a href="shop.php?category=<?= htmlspecialchars($category['slug']) ?>" class="block rounded-2xl px-4 py-2 <?= $selectedCategory === $category['slug'] ? 'bg-primary/10 text-primary' : 'hover:text-primary' ?>"><?= htmlspecialchars($category['name']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-green-800">Sort by</h2>
                <select class="mt-4 w-full rounded-2xl border border-gray-200 p-3 text-sm text-gray-700">
                    <option>Best Selling</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest Arrivals</option>
                </select>
            </div>
            <div class="rounded-3xl bg-[#F0F9F4] p-6">
                <h3 class="font-semibold text-green-800">Need help?</h3>
                <p class="mt-3 text-sm text-gray-600">Contact our farm advisors for product recommendations and order assistance.</p>
            </div>
        </aside>
        <div class="lg:col-span-3">
            <?php if (empty($products)): ?>
                <div class="rounded-3xl bg-white p-10 shadow-soft text-center text-gray-700">
                    <h2 class="text-2xl font-semibold text-green-900">No products found</h2>
                    <p class="mt-3">Try another search or select a different category to discover farm products.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    <?php foreach ($products as $product): ?>
                        <article class="rounded-3xl bg-white p-6 shadow-soft transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="h-52 rounded-3xl bg-cover bg-center <?= $product['image_url'] ? '' : 'bg-gray-100' ?>" style="background-image: url('<?= htmlspecialchars($product['image_url'] ?: 'assets/images/placeholder.svg') ?>');"></div>
                            <div class="mt-6">
                                <span class="inline-flex rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary"><?= htmlspecialchars($product['category_name']) ?></span>
                                <h3 class="mt-4 text-xl font-semibold text-gray-900"><?= htmlspecialchars($product['name']) ?></h3>
                                <p class="mt-3 text-gray-600"><?= htmlspecialchars($product['short_description']) ?></p>
                                <div class="mt-5 flex items-center justify-between text-sm text-gray-700">
                                    <span class="font-semibold text-primary">$<?= number_format($product['price'], 2) ?></span>
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800"><?= htmlspecialchars($product['availability']) ?></span>
                                </div>
                                <div class="mt-6 flex items-center justify-between gap-3">
                                    <a href="product.php?slug=<?= urlencode($product['slug']) ?>" class="inline-flex items-center justify-center rounded-full border border-primary px-4 py-3 text-sm font-semibold text-primary hover:bg-primary/10">View Details</a>
                                    <a href="cart.php" class="inline-flex items-center justify-center rounded-full bg-primary px-4 py-3 text-sm font-semibold text-white hover:bg-[#23622a]">Add to Cart</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="mt-10 flex justify-center">
                <nav class="inline-flex items-center gap-2 rounded-full bg-white p-3 shadow-soft">
                    <a href="#" class="rounded-full px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">Previous</a>
                    <a href="#" class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white">1</a>
                    <a href="#" class="rounded-full px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">2</a>
                    <a href="#" class="rounded-full px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">3</a>
                    <a href="#" class="rounded-full px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">Next</a>
                </nav>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>