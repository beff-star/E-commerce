<?php
require_once __DIR__ . '/includes/header.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Order History</h1>
            <p class="mt-3 text-gray-600">Review your past orders and track recent deliveries.</p>
            <div class="mt-10 space-y-6">
                <div class="rounded-3xl border border-gray-200 p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Order #EGG-1001</h2>
                            <p class="mt-2 text-sm text-gray-600">Placed on June 25, 2026</p>
                        </div>
                        <div class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">Delivered</div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3 text-gray-600">
                        <div><span class="font-semibold text-gray-900">Total</span><br>$30.92</div>
                        <div><span class="font-semibold text-gray-900">Items</span><br>2</div>
                        <div><span class="font-semibold text-gray-900">Payment</span><br>Cash on Delivery</div>
                    </div>
                </div>
                <div class="rounded-3xl border border-gray-200 p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Order #EGG-1002</h2>
                            <p class="mt-2 text-sm text-gray-600">Placed on June 21, 2026</p>
                        </div>
                        <div class="rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">Processing</div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3 text-gray-600">
                        <div><span class="font-semibold text-gray-900">Total</span><br>$18.40</div>
                        <div><span class="font-semibold text-gray-900">Items</span><br>1</div>
                        <div><span class="font-semibold text-gray-900">Payment</span><br>M-Pesa</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>