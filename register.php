<?php
require __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? ''); $em = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? '') === 'vendor' ? 'vendor' : 'buyer';
    if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) flash('Fill all fields. Password min 6 chars.');
    else {
        $s = db()->prepare('SELECT id FROM users WHERE email=?'); $s->execute([$em]);
        if ($s->fetch()) flash('Email already registered.');
        else {
            db()->prepare('INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,?,?)')
                ->execute([$n, $em, password_hash($pw, PASSWORD_DEFAULT), $role, $role === 'vendor' ? 'pending' : 'approved']);
            flash($role === 'vendor' ? 'Registered! Wait for admin approval, then login.' : 'Registered! Please login.');
            go('/login.php');
        }
    }
}
$title = 'Register'; include __DIR__ . '/includes/header.php'; ?>
<form class="box narrow" method="post"><h2>Create account</h2><?= csrf() ?>
  <label>Name</label><input name="name" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Password</label><input type="password" name="password" required>
  <label>I want to</label><select name="role"><option value="buyer">Buy products</option><option value="vendor">Sell products (vendor)</option></select>
  <button>Register</button>
</form>
<?php include __DIR__ . '/includes/footer.php';
