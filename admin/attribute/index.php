<?php
$pageTitle = 'Attributes';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_attr'])) {
    $pdo->prepare("INSERT INTO attributes (name, values_list) VALUES (?, ?)")->execute([trim($_POST['name']), trim($_POST['values_list'])]);
    redirect('/admin/attribute/index.php');
}
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM attributes WHERE id = ?")->execute([(int)$_GET['delete']]); redirect('/admin/attribute/index.php'); }
$attributes = $pdo->query("SELECT * FROM attributes ORDER BY id DESC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Attributes</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <form method="POST" class="bg-white p-5 rounded-xl border space-y-3 h-fit">
        <input type="text" name="name" required placeholder="Attribute (e.g. Vehicle)" class="w-full px-3 py-2 border rounded-lg text-sm">
        <input type="text" name="values_list" required placeholder="Sedan, Van, SUV" class="w-full px-3 py-2 border rounded-lg text-sm">
        <button name="add_attr" value="1" class="w-full py-2 bg-slate-900 text-white font-semibold rounded-lg text-sm">Save</button>
    </form>
    <div class="md:col-span-2 bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Name</th><th class="p-3">Values</th><th class="p-3">Action</th></tr></thead>
            <tbody class="divide-y">
                <?php foreach ($attributes as $a): ?>
                    <tr><td class="p-3 font-medium"><?= e($a['name']) ?></td><td class="p-3 text-slate-500"><?= e($a['values_list']) ?></td><td class="p-3"><a href="?delete=<?= (int)$a['id'] ?>" class="text-red-600 text-xs hover:underline">Delete</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
