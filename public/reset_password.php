<?php
require_once __DIR__ . '/../config/db.php';
$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > ?");
    $stmt->execute([$token, date('Y-m-d H:i:s')]);
    $user = $stmt->fetch();
    if ($user && strlen($password) >= 6) {
        $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?")->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        $msg = 'Password updated! <a href="/public/login.php" class="underline font-bold">Sign In</a>';
    } else {
        $msg = 'Invalid/expired token or password too short.';
    }
}
$pageTitle = 'Set New Password';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="max-w-md mx-auto my-12 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="font-serif text-2xl font-bold mb-4">Set New Password</h1>
    <?php if ($msg): ?><div class="mb-4 p-3 rounded-xl bg-slate-100 text-sm"><?= $msg ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <input type="password" name="password" required placeholder="New Password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm transition">Update Password</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
