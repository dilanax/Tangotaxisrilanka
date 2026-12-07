<?php
$pageTitle = 'Orders';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$_POST['status'], (int)$_POST['order_id']]);
    redirect('/admin/orders/index.php');
}
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Bookings &amp; Orders</h1>
<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Ref #</th><th class="p-3">Customer</th><th class="p-3">Total</th><th class="p-3">Status</th></tr></thead>
        <tbody class="divide-y">
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td class="p-3 font-semibold">#<?= e($o['order_number']) ?></td>
                    <td class="p-3"><?= e($o['customer_name']) ?></td>
                    <td class="p-3"><?= e($currency) ?><?= number_format((float)$o['total_amount'], 2) ?></td>
                    <td class="p-3">
                        <form method="POST"><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                            <select name="status" onchange="this.form.submit()" class="px-2 py-1 border rounded text-xs">
                                <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
