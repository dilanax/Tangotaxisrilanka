<?php
require_once __DIR__ . '/../../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_key'])) {
    unset($_SESSION['cart'][$_POST['remove_key']]);
    redirect('/pages/checkout/cart.php');
}
$cart = $_SESSION['cart'] ?? [];
$total = 0.0;
foreach ($cart as $item) { $total += (float)$item['price'] * (int)$item['quantity']; }
$pageTitle = 'Booking Cart';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-serif text-3xl font-bold mb-6">Your Booking Cart</h1>
    <?php if (empty($cart)): ?>
        <div class="bg-white p-10 rounded-2xl border text-center text-slate-500">Cart is empty. <a href="/pages/products/index.php" class="text-ocean underline">Browse Tours</a></div>
    <?php else: ?>
        <form method="POST" class="bg-white rounded-2xl border overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-4">Item</th><th class="p-4">Price</th><th class="p-4">Qty</th><th class="p-4"></th></tr></thead>
                <tbody class="divide-y">
                    <?php foreach ($cart as $k => $item): ?>
                        <tr>
                            <td class="p-4 font-semibold"><?= e($item['name']) ?></td>
                            <td class="p-4"><?= e($currency) ?><?= number_format((float)$item['price'], 2) ?></td>
                            <td class="p-4"><?= (int)$item['quantity'] ?></td>
                            <td class="p-4 text-right"><button name="remove_key" value="<?= e($k) ?>" class="text-red-600 text-xs hover:underline">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="p-6 bg-slate-50 border-t flex justify-between items-center">
                <span class="font-bold text-lg">Total: <?= e($currency) ?><?= number_format($total, 2) ?></span>
                <a href="/pages/checkout/index.php" class="px-6 py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm">Proceed to Checkout</a>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
