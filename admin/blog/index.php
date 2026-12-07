<?php
$pageTitle = 'Blog Posts';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $title = trim($_POST['title'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-')) . '-' . rand(10, 99);
    $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content) VALUES (?, ?, ?, ?)")->execute([$title, $slug, trim($_POST['excerpt'] ?? ''), trim($_POST['content'] ?? '')]);
    redirect('/admin/blog/index.php');
}
if (isset($_GET['delete'])) { $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([(int)$_GET['delete']]); redirect('/admin/blog/index.php'); }
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY id DESC")->fetchAll();
?>
<h1 class="text-2xl font-bold mb-6">Blog Posts</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form method="POST" class="bg-white p-5 rounded-xl border space-y-3 h-fit">
        <input type="text" name="title" required placeholder="Title" class="w-full px-3 py-2 border rounded-lg text-sm">
        <input type="text" name="excerpt" placeholder="Excerpt" class="w-full px-3 py-2 border rounded-lg text-sm">
        <textarea name="content" rows="4" required placeholder="Content..." class="w-full px-3 py-2 border rounded-lg text-sm"></textarea>
        <button name="add_post" value="1" class="w-full py-2 bg-slate-900 text-white font-semibold rounded-lg text-sm">Publish</button>
    </form>
    <div class="lg:col-span-2 bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-xs uppercase text-slate-500"><tr><th class="p-3">Title</th><th class="p-3">Action</th></tr></thead>
            <tbody class="divide-y">
                <?php foreach ($posts as $p): ?>
                    <tr><td class="p-3 font-medium"><?= e($p['title']) ?></td><td class="p-3"><a href="?delete=<?= (int)$p['id'] ?>" class="text-red-600 text-xs hover:underline">Delete</a></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
