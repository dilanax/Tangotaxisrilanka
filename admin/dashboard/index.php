<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalRevenue = (float)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();
?>
<h1 class="text-2xl font-bold mb-6">Dashboard Overview</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-slate-500 uppercase">Revenue</div><div class="text-2xl font-bold mt-1"><?= e($currency) ?><?= number_format($totalRevenue, 2) ?></div></div>
    <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-slate-500 uppercase">Bookings</div><div class="text-2xl font-bold mt-1"><?= $totalOrders ?></div></div>
    <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-slate-500 uppercase">Packages</div><div class="text-2xl font-bold mt-1"><?= $totalProducts ?></div></div>
    <div class="bg-white p-5 rounded-xl border"><div class="text-xs text-slate-500 uppercase">Customers</div><div class="text-2xl font-bold mt-1"><?= $totalCustomers ?></div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
