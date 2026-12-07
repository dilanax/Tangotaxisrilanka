<?php
require_once __DIR__ . '/../../config/db.php';
$slug = trim($_GET['slug'] ?? '');
$pageTitle = 'Travel Blog';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="font-serif text-3xl font-bold mb-8">Sri Lanka Travel Blog</h1>
    <?php
    $posts = $pdo->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY id DESC")->fetchAll();
    foreach ($posts as $p): ?>
        <article class="bg-white p-6 rounded-2xl border mb-4">
            <h2 class="font-bold text-xl mb-2"><?= e($p['title']) ?></h2>
            <p class="text-sm text-slate-600"><?= e($p['excerpt']) ?></p>
        </article>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
