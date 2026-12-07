<?php
require_once __DIR__ . '/auth_guard.php';
$siteName = getSetting($pdo, 'site_name', 'Tango Taxi Sri Lanka');
$currency = getSetting($pdo, 'currency_symbol', '$');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> | <?= e($siteName) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 flex min-h-screen">
<aside class="w-60 bg-slate-900 text-slate-300 flex flex-col shrink-0">
    <div class="h-16 flex items-center px-6 font-bold text-white border-b border-slate-800">🌴 Tango Admin</div>
    <nav class="flex-1 p-4 space-y-1 text-sm">
        <a href="/admin/dashboard/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Dashboard</a>
        <a href="/admin/product/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Tours &amp; Products</a>
        <a href="/admin/category/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Categories</a>
        <a href="/admin/brand/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Brands / Fleets</a>
        <a href="/admin/attribute/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Attributes</a>
        <a href="/admin/orders/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Orders</a>
        <a href="/admin/customer/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Customers</a>
        <a href="/admin/blog/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Blog Posts</a>
        <a href="/admin/gateway/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Gateways</a>
        <a href="/admin/settings/index.php" class="block px-3 py-2 rounded-lg hover:bg-slate-800 hover:text-white">Settings</a>
    </nav>
    <div class="p-4 border-t border-slate-800 text-xs flex justify-between">
        <a href="/" class="text-teal-400 hover:underline">View Site</a>
        <a href="/public/logout.php" class="text-red-400 hover:underline">Logout</a>
    </div>
</aside>
<main class="flex-1 p-8 overflow-y-auto">
