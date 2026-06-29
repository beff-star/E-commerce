</main>
<footer class="bg-white border-t border-gray-200 py-10">
    <div class="container mx-auto px-4 grid gap-8 md:grid-cols-4">
        <div>
            <h3 class="font-semibold text-lg text-green-800">Golden Eggs & Chicks</h3>
            <p class="mt-3 text-sm text-gray-600">Fresh farm eggs and healthy chicks delivered to your door with care and trust.</p>
        </div>
        <div>
            <h4 class="font-semibold text-sm uppercase text-gray-800">Quick Links</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-600">
                <li><a href="<?= url('index.php') ?>">Home</a></li>
                <li><a href="<?= url('shop.php') ?>">Shop</a></li>
                <li><a href="<?= url('about.php') ?>">About Us</a></li>
                <li><a href="<?= url('contact.php') ?>">Contact</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold text-sm uppercase text-gray-800">Contact</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-600">
                <li><i class="fas fa-phone mr-2 text-green-700"></i>+1 (234) 567-890</li>
                <li><i class="fas fa-envelope mr-2 text-green-700"></i>info@goldeneggsfarm.com</li>
                <li><i class="fas fa-map-marker-alt mr-2 text-green-700"></i>123 Farm Lane, Rural Town</li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold text-sm uppercase text-gray-800">Newsletter</h4>
            <p class="mt-3 text-sm text-gray-600">Get farm fresh deals and new arrivals straight to your inbox.</p>
            <form class="mt-4 flex flex-col gap-3" action="#" method="post">
                <input type="email" placeholder="Your email" class="rounded border border-gray-200 p-3 text-sm" />
                <button class="rounded bg-green-700 py-3 text-sm font-medium text-white hover:bg-green-800">Subscribe</button>
            </form>
        </div>
    </div>
    <div class="container mx-auto px-4 mt-10 border-t border-gray-200 pt-6 text-center text-sm text-gray-500">
        &copy; <?= date('Y') ?> Golden Eggs & Chicks Farm. All rights reserved.
    </div>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>