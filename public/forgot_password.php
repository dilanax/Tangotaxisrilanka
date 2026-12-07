<?php
require_once __DIR__ . '/../config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $token = bin2hex(random_bytes(24));
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?")->execute([$token, date('Y-m-d H:i:s', strtotime('+1 hour')), $email]);
        $message = "Reset link: <a class='underline font-bold' href='/public/reset_password.php?token=" . urlencode($token) . "'>Click here</a>";
    } else {
        $message = 'If that email exists, a reset link was generated.';
    }
}
$pageTitle = 'Forgot Password';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="max-w-md mx-auto my-12 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="font-serif text-2xl font-bold mb-4">Reset Password</h1>
    <?php if ($message): ?><div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-800 text-sm"><?= $message ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm transition">Send Reset Link</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
