<?php
$pageTitle = 'Brands';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_brand'])) {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    if ($name !== '') $pdo->prepare("INSERT INTO brands (name, slug) VALUES (?, ?)")->execute([$name, $slug]);
    redirect('/admin/brand/index.php');
}
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM brands WHERE id = ?")->execute([(int)$_GET['delete']]); redirect('/admin/brand/index.php'); }
$brands = $pdo->query("SELECT * FROM brands ORDER BY id DESC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Brands / Fleets</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <form method="POST" class="bg-white p-5 rounded-xl border space-y-3 h-fit">
        <input type="text" name="name" required placeholder="Brand Name" class="w-full px-3 py-2 border rounded-lg text-sm">
        <button name="add_brand" value="1" class="w-full py-2 bg-slate-900 text-white font-semibold rounded-lg text-sm">Save</button>
    </form>
    <div class="md:col-span-2 bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Name</th><th class="p-3">Action</th></tr></thead>
            <tbody class="divide-y">
                <?php foreach ($brands as $b): ?>
                    <tr><td class="p-3 font-medium"><?= e($b['name']) ?></td><td class="p-3"><a href="?delete=<?= (int)$b['id'] ?>" class="text-red-600 text-xs hover:underline">Delete</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
