<?php
$pageTitle = 'Golden Eggs & Chicks Farm | Fresh Eggs & Healthy Chicks';
$pageDescription = 'Discover premium fresh eggs, healthy chicks, and poultry supplies from Golden Eggs & Chicks Farm. Shop farm-fresh quality and reliable delivery today.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="relative overflow-hidden bg-cover bg-center bg-no-repeat py-24" style="background-image: url('assets/images/placeholder.svg');">
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
    <div class="container relative mx-auto px-4">
        <div class="max-w-3xl rounded-3xl bg-white/10 p-10 shadow-soft backdrop-blur-xl text-white">
            <span class="inline-flex rounded-full bg-yellow-400/20 px-4 py-2 text-sm font-semibold text-yellow-100">Fresh Eggs & Healthy Chicks</span>
            <h1 class="mt-6 text-4xl font-bold leading-tight text-white md:text-6xl">Golden Eggs & Chicks Farm</h1>
            <p class="mt-5 max-w-2xl text-lg text-gray-100">From the farm to your door, experience sustainable poultry care, premium eggs, and healthy chicks delivered with trust.</p>
            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                <a href="shop.php" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-4 text-sm font-semibold text-white shadow-lg transition hover:bg-[#23622a]">Shop Fresh Products</a>
                <a href="about.php" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-6 py-4 text-sm font-semibold text-white transition hover:border-white">Learn Our Story</a>
            </div>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-16">
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft transition hover:-translate-y-1">
            <h2 class="text-xl font-semibold text-primary">Why Choose Us</h2>
            <p class="mt-4 text-gray-600">Farm-fresh products backed by transparent sourcing, humane care, and consistent quality.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft transition hover:-translate-y-1">
            <h2 class="text-xl font-semibold text-primary">Best-In-Class Nutrition</h2>
            <p class="mt-4 text-gray-600">Our Main feed and production methods support healthier hens, stronger chicks, and better tasting eggs.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft transition hover:-translate-y-1">
            <h2 class="text-xl font-semibold text-primary">Trusted Farm Delivery</h2>
            <p class="mt-4 text-gray-600">Carefully packed and shipped to keep every order fresh, safe, and ready for your family.</p>
        </div>
    </div>
</section>
<section class="bg-[#F0F9F4] py-16">
    <div class="container mx-auto px-4">
        <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
            <div class="space-y-6">
                <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">Featured Categories</span>
                <h2 class="text-4xl font-bold text-green-900">Discover farm essentials made easy</h2>
                <p class="max-w-2xl text-gray-600">Browse curated categories for fresh eggs, chicks, feed, and poultry equipment designed for modern farm life.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <a href="shop.php?category=eggs" class="rounded-3xl border border-gray-200 bg-white p-6 text-left transition hover:shadow-lg">
                        <h3 class="font-semibold text-green-800">Fresh Eggs</h3>
                        <p class="mt-2 text-sm text-gray-600">Premium table eggs sourced from free-range hens.</p>
                    </a>
                    <a href="shop.php?category=chicks" class="rounded-3xl border border-gray-200 bg-white p-6 text-left transition hover:shadow-lg">
                        <h3 class="font-semibold text-green-800">Day-old Chicks</h3>
                        <p class="mt-2 text-sm text-gray-600">Healthy chicks ready for your flock or hatchery.</p>
                    </a>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <h3 class="font-semibold text-green-800">Farm Fresh Eggs</h3>
                    <p class="mt-3 text-gray-600">Hand-picked and quality controlled daily.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <h3 class="font-semibold text-green-800">Poultry Equipment</h3>
                    <p class="mt-3 text-gray-600">Tools and supplies for every farm.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container mx-auto px-4 py-16">
    <div class="grid gap-8 lg:grid-cols-3">
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-xl font-semibold text-green-800">Best Sellers</h3>
            <p class="mt-4 text-gray-600">Top-rated products selected by farm families and poultry lovers.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-xl font-semibold text-green-800">Testimonials</h3>
            <p class="mt-4 text-gray-600">Customers praise our fresh eggs, reliable shipping, and excellent support.</p>
        </div>
        <div class="reveal rounded-3xl bg-white p-8 shadow-soft">
            <h3 class="text-xl font-semibold text-green-800">Newsletter</h3>
            <p class="mt-4 text-gray-600">Join our farm community for weekly recipes, hatchery tips, and special offers.</p>
        </div>
    </div>
</section>
<section class="bg-white py-16">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl bg-primary/10 p-10 shadow-soft">
            <div class="grid gap-10 lg:grid-cols-4 text-center text-gray-700">
                <div>
                    <h3 class="text-3xl font-bold text-green-900">24/7</h3>
                    <p class="mt-2 text-sm">Service support</p>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-green-900">98%</h3>
                    <p class="mt-2 text-sm">Customer satisfaction</p>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-green-900">150+</h3>
                    <p class="mt-2 text-sm">Poultry products</p>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-green-900">50K</h3>
                    <p class="mt-2 text-sm">Eggs delivered</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="bg-[#F0F9F4] py-16">
    <div class="container mx-auto px-4">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="rounded-3xl bg-white p-8 shadow-soft">
                <h3 class="font-semibold text-green-800">Farm Gallery</h3>
                <p class="mt-4 text-gray-600">Catch a preview of our pasture, nursery, and product packaging process.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="h-40 rounded-3xl bg-cover bg-center" style="background-image: url('assets/images/placeholder.svg');"></div>
                <div class="h-40 rounded-3xl bg-cover bg-center" style="background-image: url('assets/images/placeholder.svg');"></div>
                <div class="h-40 rounded-3xl bg-cover bg-center" style="background-image: url('assets/images/placeholder.svg');"></div>
                <div class="h-40 rounded-3xl bg-cover bg-center" style="background-image: url('assets/images/placeholder.svg');"></div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>