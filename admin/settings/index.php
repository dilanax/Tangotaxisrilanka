<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['site_name', 'site_email', 'currency_symbol', 'order_email_template'] as $k) {
        if (isset($_POST[$k])) $pdo->prepare("REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)")->execute([$k, $_POST[$k]]);
    }
    $saved = true;
}
?>
<h1 class="text-2xl font-bold mb-6">Site Settings</h1>
<?php if (!empty($saved)): ?><div class="mb-4 p-3 bg-emerald-50 text-emerald-800 rounded-lg text-sm">Settings saved.</div><?php endif; ?>
<form method="POST" class="bg-white p-6 rounded-xl border max-w-xl space-y-4">
    <input type="text" name="site_name" value="<?= e(getSetting($pdo, 'site_name')) ?>" class="w-full px-3 py-2 border rounded-lg text-sm">
    <input type="email" name="site_email" value="<?= e(getSetting($pdo, 'site_email')) ?>" class="w-full px-3 py-2 border rounded-lg text-sm">
    <input type="text" name="currency_symbol" value="<?= e(getSetting($pdo, 'currency_symbol', '$')) ?>" class="w-full px-3 py-2 border rounded-lg text-sm">
    <textarea name="order_email_template" rows="4" class="w-full px-3 py-2 border rounded-lg text-sm"><?= e(getSetting($pdo, 'order_email_template')) ?></textarea>
    <button class="px-5 py-2 bg-slate-900 text-white font-semibold rounded-lg text-sm">Save Settings</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
