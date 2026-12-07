<?php
$pageTitle = 'Tours & Products';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-')) . '-' . rand(100, 999);
    $pdo->prepare("INSERT INTO products (category_id, name, slug, description, regular_price, is_featured) VALUES (?, ?, ?, ?, ?, 1)")
        ->execute([!empty($_POST['category_id']) ? (int)$_POST['category_id'] : null, $name, $slug, trim($_POST['description'] ?? ''), (float)($_POST['regular_price'] ?? 0)]);
    redirect('/admin/product/index.php');
}
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([(int)$_GET['delete']]); redirect('/admin/product/index.php'); }
$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Tours &amp; Products</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form method="POST" class="bg-white p-5 rounded-xl border space-y-3 h-fit">
        <h2 class="font-bold">Add Package</h2>
        <input type="text" name="name" required placeholder="Tour Name" class="w-full px-3 py-2 border rounded-lg text-sm">
        <select name="category_id" class="w-full px-3 py-2 border rounded-lg text-sm">
            <option value="">Select Category</option>
            <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
        <input type="number" step="0.01" name="regular_price" required placeholder="Price" class="w-full px-3 py-2 border rounded-lg text-sm">
        <textarea name="description" rows="3" placeholder="Description" class="w-full px-3 py-2 border rounded-lg text-sm"></textarea>
        <button name="add_product" value="1" class="w-full py-2 bg-slate-900 text-white font-semibold rounded-lg text-sm">Add</button>
    </form>
    <div class="lg:col-span-2 bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Name</th><th class="p-3">Price</th><th class="p-3">Action</th></tr></thead>
            <tbody class="divide-y">
                <?php foreach ($products as $p): ?>
                    <tr><td class="p-3 font-medium"><?= e($p['name']) ?></td><td class="p-3"><?= e($currency) ?><?= number_format((float)$p['regular_price'], 2) ?></td><td class="p-3"><a href="?delete=<?= (int)$p['id'] ?>" class="text-red-600 text-xs hover:underline">Delete</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
