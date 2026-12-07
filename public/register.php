<?php
require_once __DIR__ . '/../config/db.php';
if (isLoggedIn()) redirect('/');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Please provide a valid name, email, and password (6+ chars).';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered.';
        } else {
            $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')")->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'customer';
            redirect('/');
        }
    }
}
$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="max-w-md mx-auto my-12 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
    <h1 class="font-serif text-2xl font-bold mb-6">Create Account</h1>
    <?php if ($error): ?><div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 text-sm"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="text" name="name" required placeholder="Full Name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <input type="password" name="password" required placeholder="Password (6+ chars)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-ocean text-white font-semibold rounded-xl text-sm transition">Register</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
