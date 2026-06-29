<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl bg-white p-10 shadow-soft">
            <h1 class="text-3xl font-bold text-green-800">Your Shopping Cart</h1>
            <p class="mt-4 text-gray-600">Review the products you plan to order, update quantities, or remove items.</p>
            <div class="mt-10 overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-600">
                    <thead class="border-b border-gray-200 text-gray-900">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Price</th>
                            <th class="px-6 py-4">Quantity</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200">
                            <td class="px-6 py-4">Farm Fresh Eggs</td>
                            <td class="px-6 py-4">$12.00</td>
                            <td class="px-6 py-4"><input type="number" value="2" class="w-24 rounded border border-gray-200 p-2"></td>
                            <td class="px-6 py-4">$24.00</td>
                            <td class="px-6 py-4 text-right"><button class="text-red-600 hover:text-red-800">Remove</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-10 flex flex-col gap-4 lg:flex-row lg:justify-end lg:items-center">
                <div class="rounded-3xl bg-green-50 p-8 text-gray-700">
                    <p class="text-sm uppercase tracking-wide text-green-700">Order summary</p>
                    <div class="mt-4 space-y-2 text-gray-600">
                        <div class="flex justify-between"><span>Subtotal</span><span>$24.00</span></div>
                        <div class="flex justify-between"><span>Tax</span><span>$1.92</span></div>
                        <div class="flex justify-between"><span>Shipping</span><span>$5.00</span></div>
                        <div class="mt-4 border-t border-gray-200 pt-4 flex justify-between text-lg font-semibold"><span>Total</span><span>$30.92</span></div>
                    </div>
                </div>
                <a href="checkout.php" class="rounded-full bg-green-700 px-8 py-4 text-sm font-semibold text-white hover:bg-green-800">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>