<?php
$pageTitle = 'Product Details | Golden Eggs & Chicks Farm';
$pageDescription = 'View product details and order premium eggs, chicks, feed, and poultry equipment from Golden Eggs & Chicks Farm.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/database/connection.php';

$productSlug = trim($_GET['slug'] ?? '');
if (empty($productSlug)) {
    header('Location: shop.php');
    exit;
}

$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = :slug LIMIT 1');
$stmt->execute(['slug' => $productSlug]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: shop.php');
    exit;
}

$recommendedStmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = :category_id AND p.id != :product_id ORDER BY p.rating DESC, p.created_at DESC LIMIT 3');
$recommendedStmt->execute(['category_id' => $product['category_id'], 'product_id' => $product['id']]);
$recommendedProducts = $recommendedStmt->fetchAll();
?>
<section class="bg-[#F8F9FA] py-16">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                <div class="rounded-[2rem] bg-cover bg-center bg-no-repeat" style="background-image: url('<?= htmlspecialchars($product['image_url'] ?: asset('images/placeholder.svg')) ?>'); min-height: 460px;"></div>
                <div>
                    <span class="inline-flex rounded-full bg-primary/10 px-4 py-2 text-sm font-semibold text-primary"><?= htmlspecialchars($product['category_name']) ?></span>
                    <h1 class="mt-6 text-4xl font-bold text-green-900"><?= htmlspecialchars($product['name']) ?></h1>
                    <p class="mt-4 max-w-2xl text-gray-600"><?= htmlspecialchars($product['short_description']) ?></p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        <span class="text-3xl font-bold text-primary">$<?= number_format($product['price'], 2) ?></span>
                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800"><?= htmlspecialchars($product['availability']) ?></span>
                    </div>
                    <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                        <a href="cart.php" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-4 text-sm font-semibold text-white hover:bg-[#23622a]">Add to Cart</a>
                        <a href="shop.php?category=<?= htmlspecialchars($product['category_slug']) ?>" class="inline-flex items-center justify-center rounded-full border border-primary px-6 py-4 text-sm font-semibold text-primary hover:bg-primary/10">More in <?= htmlspecialchars($product['category_name']) ?></a>
                    </div>
                    <div class="mt-10 grid gap-6 sm:grid-cols-2">
                        <div class="rounded-3xl bg-green-50 p-6">
                            <h3 class="font-semibold text-green-800">SKU</h3>
                            <p class="mt-2 text-gray-700"><?= htmlspecialchars($product['sku']) ?></p>
                        </div>
                        <div class="rounded-3xl bg-green-50 p-6">
                            <h3 class="font-semibold text-green-800">Rating</h3>
                            <p class="mt-2 text-gray-700"><?= htmlspecialchars(number_format($product['rating'], 1)) ?> / 5</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-10 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-3xl bg-white p-10 shadow-soft">
                <h2 class="text-2xl font-bold text-green-900">Product Details</h2>
                <p class="mt-4 text-gray-600"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>
            <aside class="rounded-3xl bg-[#F0F9F4] p-10 shadow-soft">
                <h2 class="text-2xl font-bold text-green-900">Order Summary</h2>
                <div class="mt-6 space-y-4 text-gray-700">
                    <div class="flex justify-between"><span>Price</span><span>$<?= number_format($product['price'], 2) ?></span></div>
                    <div class="flex justify-between"><span>Availability</span><span><?= htmlspecialchars($product['availability']) ?></span></div>
                    <div class="flex justify-between"><span>Stock</span><span><?= htmlspecialchars($product['stock']) ?></span></div>
                </div>
            </aside>
        </div>
        <?php if (!empty($recommendedProducts)): ?>
            <div class="mt-10">
                <h2 class="text-2xl font-bold text-green-900">You may also like</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    <?php foreach ($recommendedProducts as $recommendation): ?>
                        <article class="rounded-3xl bg-white p-6 shadow-soft transition hover:-translate-y-1">
                            <div class="h-44 rounded-[1.5rem] bg-cover bg-center" style="background-image: url('<?= htmlspecialchars($recommendation['image_url'] ?: asset('images/placeholder.svg')) ?>');"></div>
                            <h3 class="mt-5 text-lg font-semibold text-gray-900"><?= htmlspecialchars($recommendation['name']) ?></h3>
                            <p class="mt-3 text-sm text-gray-600"><?= htmlspecialchars($recommendation['short_description']) ?></p>
                            <div class="mt-5 flex items-center justify-between text-sm text-gray-700">
                                <span class="font-semibold text-primary">$<?= number_format($recommendation['price'], 2) ?></span>
                                <a href="product.php?slug=<?= urlencode($recommendation['slug']) ?>" class="text-primary hover:text-primary/80">View</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>