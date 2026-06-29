<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 grid gap-10 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Checkout</h1>
            <p class="mt-4 text-gray-600">Enter your delivery details and select a payment method to complete your order.</p>
            <form action="#" method="post" class="mt-8 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Full Name</label>
                    <input type="text" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Email Address</label>
                    <input type="email" class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Delivery Address</label>
                    <textarea class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" rows="4" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Payment Method</label>
                    <select class="mt-3 w-full rounded-2xl border border-gray-200 p-4 text-sm" required>
                        <option>Cash on Delivery</option>
                        <option>M-Pesa</option>
                        <option>Bank Transfer</option>
                    </select>
                </div>
                <button class="w-full rounded-full bg-green-700 px-6 py-4 text-sm font-semibold text-white hover:bg-green-800">Confirm Order</button>
            </form>
        </div>
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h2 class="text-2xl font-semibold text-green-800">Order Summary</h2>
            <div class="mt-6 space-y-4 text-gray-600">
                <div class="rounded-3xl bg-green-50 p-6">
                    <div class="flex justify-between"><span>Farm Fresh Eggs</span><span>$24.00</span></div>
                    <div class="mt-2 flex justify-between text-sm text-gray-500"><span>Quantity</span><span>2</span></div>
                </div>
                <div class="rounded-3xl bg-green-50 p-6">
                    <div class="flex justify-between"><span>Subtotal</span><span>$24.00</span></div>
                    <div class="flex justify-between text-sm text-gray-500"><span>Shipping</span><span>$5.00</span></div>
                    <div class="flex justify-between text-sm text-gray-500"><span>Tax</span><span>$1.92</span></div>
                </div>
                <div class="rounded-3xl bg-green-700 p-6 text-white">
                    <div class="flex justify-between text-lg font-semibold"><span>Total</span><span>$30.92</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>