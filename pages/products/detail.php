<?php
require_once __DIR__ . '/../../config/db.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? LIMIT 1");
$stmt->execute([$slug]);
$product = $stmt->fetch();
if (!$product) { require_once __DIR__ . '/../../includes/404.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $price = !empty($product['sale_price']) ? (float)$product['sale_price'] : (float)$product['regular_price'];
    $_SESSION['cart'][$product['id']] = ['product_id' => $product['id'], 'name' => $product['name'], 'price' => $price, 'quantity' => $qty];
    redirect('/pages/checkout/cart.php');
}
$pageTitle = $product['name'];
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <span class="text-xs font-bold text-ocean uppercase"><?= e($product['category_name'] ?? 'Tour') ?></span>
        <h1 class="font-serif text-3xl font-bold mt-1 mb-3"><?= e($product['name']) ?></h1>
        <p class="text-2xl font-extrabold mb-4"><?= e($currency) ?><?= number_format((float)($product['sale_price'] ?: $product['regular_price']), 2) ?></p>
        <p class="text-slate-600 text-sm leading-relaxed mb-6"><?= nl2br(e($product['description'])) ?></p>
        <form method="POST" class="flex gap-3">
            <input type="number" name="quantity" value="1" min="1" class="w-20 px-3 py-2.5 rounded-xl border border-slate-200 text-center">
            <button type="submit" name="add_to_cart" value="1" class="px-6 py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm transition">Add to Booking Cart</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
