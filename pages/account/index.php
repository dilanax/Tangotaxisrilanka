<?php
require_once __DIR__ . '/../../config/db.php';
if (!isLoggedIn()) redirect('/public/login.php');
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
$pageTitle = 'My Account';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="font-serif text-3xl font-bold mb-6">Hello, <?= e($_SESSION['user_name']) ?></h1>
    <div class="bg-white rounded-2xl border overflow-hidden">
        <div class="p-4 border-b font-bold">Booking History</div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Ref #</th><th class="p-3">Total</th><th class="p-3">Status</th></tr></thead>
            <tbody class="divide-y">
                <?php foreach ($orders as $o): ?>
                    <tr><td class="p-3 font-semibold">#<?= e($o['order_number']) ?></td><td class="p-3"><?= e($currency) ?><?= number_format((float)$o['total_amount'], 2) ?></td><td class="p-3"><?= e(ucfirst($o['status'])) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
