<?php
$pageTitle = 'Home | Golden Eggs & Chicks Farm';
$pageDescription = 'Explore Golden Eggs & Chicks Farm. Shop fresh eggs, chicks, poultry feed, and equipment from our trusted farm.';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/database/connection.php';

$categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name')->fetchAll();
$featuredProducts = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.rating DESC, p.created_at DESC LIMIT 3')->fetchAll();
?>
<section class="bg-white py-16">
    <div class="container mx-auto px-4">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div class="space-y-6">
                <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">Welcome</span>
                <h1 class="text-5xl font-bold text-green-900">Premium Eggs, Chicks & Poultry Supplies</h1>
                <p class="max-w-2xl text-lg text-gray-600">Shop with confidence from our trusted farm, featuring sustainable poultry care and reliable delivery.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="shop.php" class="rounded-full bg-primary px-6 py-4 text-sm font-semibold text-white hover:bg-[#23622a]">Shop Products</a>
                    <a href="about.php" class="rounded-full border border-primary px-6 py-4 text-sm font-semibold text-primary hover:bg-primary/10">Our Story</a>
                </div>
            </div>
            <div class="rounded-[2rem] bg-cover bg-center bg-no-repeat" style="background-image: url('assets/images/placeholder.svg'); min-height: 420px;"></div>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-16">
    <div class="rounded-3xl bg-[#F0F9F4] p-10 shadow-soft">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-3">
                <h2 class="text-xl font-semibold text-green-800">Farm Favorites</h2>
                <p class="text-gray-600">Browse our highest-rated products and farm essentials loved by customers.</p>
            </div>
            <?php foreach ($featuredProducts as $product): ?>
                <div class="rounded-3xl bg-white p-6 shadow transition hover:-translate-y-1">
                    <h3 class="font-semibold text-green-900"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="mt-3 text-gray-600"><?= htmlspecialchars($product['short_description']) ?></p>
                    <span class="mt-4 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">$<?= number_format($product['price'], 2) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-16">
    <div class="grid gap-8 lg:grid-cols-4">
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-lg font-semibold text-green-800">Farm Story</h3>
            <p class="mt-4 text-gray-600">Built on decades of poultry expertise, our farm prioritizes ethical production and transparency.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-lg font-semibold text-green-800">Quality Service</h3>
            <p class="mt-4 text-gray-600">Friendly support that helps you choose the right products for your flock.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-lg font-semibold text-green-800">Fast Delivery</h3>
            <p class="mt-4 text-gray-600">Reliable shipping with careful handling for every order.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-lg font-semibold text-green-800">Flexible Payments</h3>
            <p class="mt-4 text-gray-600">Cash on Delivery, M-Pesa, and bank transfer options are available.</p>
        </div>
    </div>
</section>
<section class="bg-[#F0F9F4] py-16">
    <div class="container mx-auto px-4">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">Customer Reviews</span>
                <h2 class="mt-4 text-3xl font-bold text-green-900">What farm customers love</h2>
                <p class="mt-3 text-gray-600">Hear from people who trust our eggs, chicks, and poultry supplies for everyday farm life.</p>
            </div>
            <div class="space-y-6">
                <div class="rounded-3xl bg-white p-8 shadow-soft">
                    <p class="text-gray-600">"The eggs arrive fresh every time and the chicks are healthy. Excellent service."</p>
                    <p class="mt-4 text-sm font-semibold text-green-900">– Sarah M.</p>
                </div>
                <div class="rounded-3xl bg-white p-8 shadow-soft">
                    <p class="text-gray-600">"Easy ordering and great customer care. Highly recommend Golden Eggs & Chicks."</p>
                    <p class="mt-4 text-sm font-semibold text-green-900">– Kevin T.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-16">
    <div class="grid gap-8 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h2 class="text-3xl font-bold text-green-900">Frequently Asked Questions</h2>
            <div class="mt-8 space-y-4 text-gray-600">
                <div>
                    <h3 class="font-semibold">How soon will my order arrive?</h3>
                    <p class="mt-2">Most orders ship within 48 hours, with delivery windows depending on your location.</p>
                </div>
                <div>
                    <h3 class="font-semibold">Can I order chicks and feed together?</h3>
                    <p class="mt-2">Yes, you can combine items in one order and select the payment method that works for you.</p>
                </div>
            </div>
        </div>
        <div class="rounded-3xl bg-green-700 p-10 text-white shadow-soft">
            <h2 class="text-3xl font-bold">Join our newsletter</h2>
            <p class="mt-4 text-gray-100">Get farm updates, new arrivals, and exclusive offers delivered to your inbox.</p>
            <form class="mt-6 space-y-4">
                <input type="email" placeholder="Your email" class="w-full rounded-2xl border border-green-300 bg-white/10 p-4 text-sm text-white outline-none focus:border-white" />
                <button class="w-full rounded-full bg-secondary px-6 py-4 text-sm font-semibold text-white hover:bg-[#d18b00]">Subscribe</button>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>