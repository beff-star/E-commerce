<?php
$pageTitle = 'Contact | Golden Eggs & Chicks Farm';
$pageDescription = 'Contact Golden Eggs & Chicks Farm for orders, support, and poultry product inquiries. Reach us by phone, email, or our contact form.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="bg-[#F0F9F4] py-16">
    <div class="container mx-auto px-4">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="rounded-3xl bg-primary p-12 text-white shadow-soft">
                <h1 class="text-4xl font-bold">Contact Us</h1>
                <p class="mt-4 text-gray-100">Need assistance with an order, product recommendation, or farm details? We’re here to help.</p>
                <div class="mt-10 space-y-5 text-sm text-gray-100">
                    <div class="flex items-center gap-3"><i class="fas fa-phone text-yellow-300"></i><span>+1 (234) 567-890</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-envelope text-yellow-300"></i><span>info@goldeneggsfarm.com</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-yellow-300"></i><span>123 Farm Lane, Rural Town</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-clock text-yellow-300"></i><span>Mon - Sat: 8:00 AM - 6:00 PM</span></div>
                </div>
            </div>
            <div class="rounded-3xl bg-white p-10 shadow-soft">
                <form action="#" method="post" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Name</label>
                        <input type="text" class="mt-2 w-full rounded-2xl border border-gray-200 p-4 text-sm" placeholder="Your name">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Email</label>
                        <input type="email" class="mt-2 w-full rounded-2xl border border-gray-200 p-4 text-sm" placeholder="Your email">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Message</label>
                        <textarea class="mt-2 w-full rounded-2xl border border-gray-200 p-4 text-sm" rows="5" placeholder="Write your message"></textarea>
                    </div>
                    <button class="rounded-full bg-primary px-6 py-4 text-sm font-semibold text-white hover:bg-[#23622a]">Send Message</button>
                </form>
            </div>
        </div>
        <div class="mt-16 grid gap-10 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-10 shadow-soft">
                <h2 class="text-2xl font-bold text-green-900">Google Maps</h2>
                <div class="mt-6 h-80 rounded-3xl bg-gray-200"></div>
            </div>
            <div class="rounded-3xl bg-white p-10 shadow-soft">
                <h2 class="text-2xl font-bold text-green-900">Common Questions</h2>
                <div class="mt-6 space-y-4 text-gray-600">
                    <div>
                        <h3 class="font-semibold">How do I place an order?</h3>
                        <p class="mt-2">Select your items on the shop page, add them to cart, and complete checkout with your preferred payment method.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold">Do you ship outside the region?</h3>
                        <p class="mt-2">We currently serve local and regional delivery zones. Contact us for bulk order inquiries.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>