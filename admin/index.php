<?php
require __DIR__ . '/../includes/functions.php';
need('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'status' && in_array($_POST['status'], ['approved', 'pending', 'blocked']))
        db()->prepare('UPDATE users SET status=? WHERE id=? AND role<>"admin"')->execute([$_POST['status'], (int)$_POST['id']]);
    if (($_POST['action'] ?? '') === 'category' && trim($_POST['name']) !== '')
        db()->prepare('INSERT IGNORE INTO categories(name) VALUES(?)')->execute([trim($_POST['name'])]);
    flash('Saved.'); go('/admin/');
}
$users = db()->query('SELECT * FROM users ORDER BY role, id')->fetchAll();
$s = db()->query('SELECT (SELECT COUNT(*) FROM users WHERE role="vendor") v,(SELECT COUNT(*) FROM users WHERE role="buyer") b,(SELECT COUNT(*) FROM products) p,(SELECT COUNT(*) FROM orders) o,(SELECT COALESCE(SUM(total),0) FROM orders) r')->fetch();
$ch = db()->query('SELECT DATE(created_at) d, SUM(total) s FROM orders GROUP BY d ORDER BY d DESC LIMIT 7')->fetchAll();
$title = 'Admin'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Admin Dashboard 🛡️</h2>
<div class="stats"><?= stat_card("🏪", $s["v"], "Vendors", "s1") ?><?= stat_card("👥", $s["b"], "Buyers", "s2") ?><?= stat_card("📦", $s["p"], "Products", "s4") ?><?= stat_card("🧾", $s["o"], "Orders", "s3") ?><?= stat_card("💰", money($s["r"]), "Total sales", "s5") ?></div>
<div class="box"><h3>Platform sales — last 7 days (ETB)</h3><?= chart($ch) ?></div>
<form class="row box" method="post"><?= csrf() ?><input type="hidden" name="action" value="category"><input name="name" placeholder="New category name" required><button>Add category</button></form>
<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Change</th></tr>
<?php foreach ($users as $x): ?><tr><td><?= $x['id'] ?></td><td><?= e($x['name']) ?></td><td><?= e($x['email']) ?></td><td><?= $x['role'] ?></td><td><span class="tag"><?= $x['status'] ?></span></td>
<td><?php if ($x['role'] !== 'admin'): ?><form method="post"><?= csrf() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $x['id'] ?>">
<select name="status"><?php foreach (['approved', 'pending', 'blocked'] as $st): ?><option <?= $x['status'] === $st ? 'selected' : '' ?>><?= $st ?></option><?php endforeach; ?></select> <button>Save</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</table><?php include __DIR__ . '/../includes/footer.php';
