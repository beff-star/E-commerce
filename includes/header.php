<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'Golden Eggs & Chicks Farm sells fresh eggs, healthy chicks, and poultry essentials with dependable delivery and premium care.';
$pageKeywords = $pageKeywords ?? 'fresh eggs, chicks, poultry feed, farm supplies, eggs delivery, hatchery, broilers, layers';
$pageUrl = $pageUrl ?? url(basename($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($pageUrl) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($pageUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= asset('images/og-image.svg') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2E7D32',
                        secondary: '#F9A825',
                        accent: '#FF9800',
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="https://kit.fontawesome.com/a6b7d2a07b.js" crossorigin="anonymous"></script>
</head>
<body class="bg-[#F8F9FA] text-[#333333] font-inter">
<header class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="container mx-auto flex items-center justify-between px-4 py-4">
        <a href="<?= url('/index.php') ?>" class="flex items-center gap-3 font-bold text-lg text-primary">
            <i class="fas fa-egg fa-lg"></i>
            <span>Golden Eggs & Chicks</span>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm text-gray-700">
            <a href="<?= url('/index.php') ?>" class="hover:text-primary">Home</a>
            <a href="<?= url('/shop.php') ?>" class="hover:text-primary">Shop</a>
            <a href="<?= url('/about.php') ?>" class="hover:text-primary">About</a>
            <a href="<?= url('/contact.php') ?>" class="hover:text-primary">Contact</a>
        </nav>
        <div class="flex items-center gap-4">
            <a href="<?= url('/cart.php') ?>" class="text-gray-700 hover:text-primary"><i class="fas fa-shopping-cart"></i></a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="<?= url('/profile.php') ?>" class="text-sm text-gray-700 hover:text-primary">My Account</a>
            <?php else: ?>
                <a href="<?= url('/login.php') ?>" class="text-sm text-gray-700 hover:text-primary">Login</a>
            <?php endif; ?>
        </div>
        <button class="md:hidden text-gray-700" id="mobileMenuButton"><i class="fas fa-bars"></i></button>
    </div>
</header>
<div class="hidden bg-white shadow-sm md:hidden" id="mobileMenu">
    <div class="container mx-auto px-4 py-4 flex flex-col gap-3">
        <a href="<?= url('/index.php') ?>" class="text-gray-700">Home</a>
        <a href="<?= url('/shop.php') ?>" class="text-gray-700">Shop</a>
        <a href="<?= url('/about.php') ?>" class="text-gray-700">About</a>
        <a href="<?= url('/contact.php') ?>" class="text-gray-700">Contact</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="<?= url('/profile.php') ?>" class="text-gray-700">My Account</a>
            <a href="<?= url('/logout.php') ?>" class="text-gray-700">Logout</a>
        <?php else: ?>
            <a href="<?= url('/login.php') ?>" class="text-gray-700">Login</a>
            <a href="<?= url('/register.php') ?>" class="text-gray-700">Register</a>
        <?php endif; ?>
    </div>
</div>
<main class="min-h-screen">