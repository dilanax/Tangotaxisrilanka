<?php
require_once __DIR__ . '/../config/db.php';
if (isLoggedIn()) redirect(isAdmin() ? '/admin/dashboard/index.php' : '/');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        redirect($user['role'] === 'admin' ? '/admin/dashboard/index.php' : '/');
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Sign In';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="max-w-md mx-auto my-12 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="font-serif text-2xl font-bold mb-2">Welcome Back</h1>
    <p class="text-sm text-slate-500 mb-6">Sign in to manage your Sri Lanka bookings.</p>
    <?php if ($error): ?><div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <input type="password" name="password" required placeholder="Password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <div class="flex justify-between text-xs"><a href="/public/forgot_password.php" class="text-ocean hover:underline">Forgot password?</a><a href="/public/register.php" class="text-slate-600 hover:underline">Create account</a></div>
        <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm transition">Sign In</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
