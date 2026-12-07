<?php
require_once __DIR__ . '/../../config/db.php';
$q = trim($_GET['q'] ?? '');
$catSlug = trim($_GET['category'] ?? '');
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];
if ($q !== '') { $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)"; $params[] = "%{$q}%"; $params[] = "%{$q}%"; }
if ($catSlug !== '') { $sql .= " AND c.slug = ?"; $params[] = $catSlug; }
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query("SELECT name, slug FROM categories ORDER BY name ASC")->fetchAll();
$pageTitle = 'Tours & Transfers';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <h1 class="font-serif text-3xl font-bold">Tours &amp; Transfers</h1>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search..." class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
            <select name="category" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                <option value="">All Categories</option>
                <?php foreach ($categories as $c): ?><option value="<?= e($c['slug']) ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
            </select>
            <button class="px-4 py-2 bg-slate-900 text-white text-sm font-semibold rounded-xl">Filter</button>
        </form>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($products as $p): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col shadow-sm">
                <span class="text-xs font-bold text-ocean uppercase"><?= e($p['category_name'] ?? 'Tour') ?></span>
                <h3 class="font-bold text-slate-900 mt-1 mb-2"><?= e($p['name']) ?></h3>
                <div class="mt-auto pt-4 flex items-center justify-between">
                    <span class="text-lg font-extrabold"><?= e($currency) ?><?= number_format((float)($p['sale_price'] ?: $p['regular_price']), 2) ?></span>
                    <a href="/pages/products/detail.php?slug=<?= e($p['slug']) ?>" class="px-3.5 py-1.5 bg-slate-900 hover:bg-ocean text-white text-xs font-semibold rounded-xl">Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
