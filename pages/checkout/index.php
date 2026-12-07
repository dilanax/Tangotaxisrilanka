<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/email_helper.php';
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) redirect('/pages/checkout/cart.php');
$total = 0.0;
foreach ($cart as $item) { $total += (float)$item['price'] * (int)$item['quantity']; }
$orderSuccess = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderNumber = 'TT-' . strtoupper(substr(uniqid(), -6));
    $pdo->prepare("INSERT INTO orders (user_id, order_number, customer_name, customer_email, customer_phone, shipping_address, payment_method, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')")
        ->execute([$_SESSION['user_id'] ?? null, $orderNumber, trim($_POST['customer_name']), trim($_POST['customer_email']), trim($_POST['customer_phone']), trim($_POST['shipping_address']), $_POST['payment_method'] ?? 'cod', $total]);
    $orderId = $pdo->lastInsertId();
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
    foreach ($cart as $item) { $itemStmt->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $item['price']]); }
    sendOrderConfirmationEmail($pdo, ['order_number' => $orderNumber, 'customer_name' => trim($_POST['customer_name']), 'customer_email' => trim($_POST['customer_email']), 'total_amount' => $total]);
    unset($_SESSION['cart']);
    $orderSuccess = $orderNumber;
}
$pageTitle = 'Checkout';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-2xl mx-auto px-4 py-12">
    <?php if ($orderSuccess): ?>
        <div class="bg-white p-10 rounded-2xl border text-center">
            <h1 class="font-serif text-2xl font-bold mb-2">Booking Confirmed!</h1>
            <p class="text-slate-600 mb-4">Reference: <strong>#<?= e($orderSuccess) ?></strong></p>
            <a href="/" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-semibold">Return Home</a>
        </div>
    <?php else: ?>
        <h1 class="font-serif text-3xl font-bold mb-6">Complete Booking</h1>
        <form method="POST" class="bg-white p-8 rounded-2xl border space-y-4">
            <input type="text" name="customer_name" required placeholder="Full Name" value="<?= e($_SESSION['user_name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border text-sm">
            <input type="email" name="customer_email" required placeholder="Email" value="<?= e($_SESSION['user_email'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border text-sm">
            <input type="text" name="customer_phone" required placeholder="WhatsApp / Phone" class="w-full px-4 py-2.5 rounded-xl border text-sm">
            <textarea name="shipping_address" required placeholder="Pickup Hotel / Location" class="w-full px-4 py-2.5 rounded-xl border text-sm"></textarea>
            <button class="w-full py-3 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm">Confirm Booking (<?= e($currency) ?><?= number_format($total, 2) ?>)</button>
        </form>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
