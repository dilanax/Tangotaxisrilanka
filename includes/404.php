<?php
http_response_code(404);
$pageTitle = 'Page Not Found';
require_once __DIR__ . '/header.php';
?>
<div class="max-w-xl mx-auto my-20 text-center px-4">
    <p class="text-6xl font-extrabold text-ocean mb-4">404</p>
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Page Not Found</h1>
    <a href="/" class="inline-block mt-4 px-6 py-3 bg-slate-900 text-white font-semibold rounded-xl hover:bg-ocean transition">Back to Home</a>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
