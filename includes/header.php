<?php
require_once __DIR__ . '/../config/db.php';
$siteName = getSetting($pdo, 'site_name', 'Tango Taxi Sri Lanka');
$currency = getSetting($pdo, 'currency_symbol', '$');
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['quantity'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(isset($pageTitle) ? "{$pageTitle} | {$siteName}" : $siteName) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['"Playfair Display"', 'serif'] },
                    colors: { ivory: '#FAF8F5', ocean: { DEFAULT: '#0D9488', dark: '#0F766E' } }
                }
            }
        }
    </script>
</head>
<body class="bg-ivory text-slate-900 flex flex-col min-h-screen">
<header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2 font-extrabold text-slate-900">
            <span class="w-8 h-8 rounded-lg bg-ocean text-white flex items-center justify-center text-sm">🌴</span>
            <span><?= e($siteName) ?></span>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="/pages/products/index.php" class="hover:text-ocean">Packages</a>
            <a href="/pages/blog/index.php" class="hover:text-ocean">Travel Blog</a>
            <a href="/pages/checkout/cart.php" class="hover:text-ocean">Cart (<?= $cartCount ?>)</a>
        </nav>
        <div class="flex items-center gap-3 text-sm">
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?><a href="/admin/dashboard/index.php" class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 font-semibold">Admin</a><?php endif; ?>
                <a href="/pages/account/index.php" class="font-medium hover:text-ocean">Account</a>
                <a href="/public/logout.php" class="text-red-600 hover:underline">Logout</a>
            <?php else: ?>
                <a href="/public/login.php" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-ocean text-white font-semibold transition">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="flex-1">
