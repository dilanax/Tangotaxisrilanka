<?php
$pageTitle = 'Customers';
require_once __DIR__ . '/../includes/header.php';
$customers = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Customers</h1>
<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th></tr></thead>
        <tbody class="divide-y">
            <?php foreach ($customers as $u): ?>
                <tr><td class="p-3 font-medium"><?= e($u['name']) ?></td><td class="p-3"><?= e($u['email']) ?></td><td class="p-3 uppercase text-xs"><?= e($u['role']) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
