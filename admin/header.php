<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="bg-gray-100 text-gray-900 font-inter">
<header class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="container mx-auto flex flex-wrap items-center justify-between px-4 py-4 gap-4">
        <a href="dashboard.php" class="flex items-center gap-3 font-bold text-lg text-green-700">
            <i class="fas fa-home fa-lg"></i>
            <span>Admin Panel</span>
        </a>
        <nav class="flex flex-wrap items-center gap-4 text-sm text-gray-700">
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="orders.php">Orders</a>
            <a href="customers.php">Customers</a>
            <a href="categories.php">Categories</a>
            <a href="logout.php" class="text-red-600">Logout</a>
        </nav>
    </div>
</header>
<main class="min-h-screen py-10">