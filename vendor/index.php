<?php
require __DIR__ . '/../includes/functions.php';
$u = need('vendor');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    db()->prepare('DELETE FROM products WHERE id=? AND vendor_id=?')->execute([(int)$_POST['id'], $u['id']]);
    flash('Product deleted.'); go('/vendor/');
}
$st = db()->prepare('SELECT * FROM products WHERE vendor_id=? ORDER BY id DESC'); $st->execute([$u['id']]); $ps = $st->fetchAll();
$st = db()->prepare('SELECT COUNT(*) n, COALESCE(SUM(qty*price),0) s FROM order_items WHERE vendor_id=? AND status<>"cancelled"'); $st->execute([$u['id']]); $t = $st->fetch();
$st = db()->prepare('SELECT DATE(o.created_at) d, SUM(oi.qty*oi.price) s FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.vendor_id=? AND oi.status<>"cancelled" GROUP BY d ORDER BY d DESC LIMIT 7'); $st->execute([$u['id']]); $ch = $st->fetchAll();
$st = db()->prepare('SELECT COUNT(*) FROM order_items WHERE vendor_id=? AND status="pending"'); $st->execute([$u['id']]); $pend = $st->fetchColumn();
$title = 'Vendor Dashboard'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Welcome, <?= e($u['name']) ?> 👋</h2>
<div class="stats"><?= stat_card("📦", count($ps), "Products", "s1") ?><?= stat_card("🛒", $t["n"], "Items sold", "s2") ?><?= stat_card("💰", money($t["s"]), "Revenue", "s3") ?><?= stat_card("⏳", $pend, "Pending orders", "s4") ?></div>
<div class="box"><h3>Sales — last 7 days (ETB)</h3><?= chart($ch) ?></div>
<p><a class="btn" href="<?= BASE ?>/vendor/product_form.php">+ Add product</a></p>
<table><tr><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
<?php foreach ($ps as $p): ?><tr><td><img src="<?= img($p) ?>" width="50"></td><td><?= e($p['name']) ?></td><td><?= money($p['price']) ?></td><td><?= $p['stock'] ?></td>
<td><a class="btn gray" href="<?= BASE ?>/vendor/product_form.php?id=<?= $p['id'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Delete?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="red">Delete</button></form></td></tr><?php endforeach; ?>
</table><?php include __DIR__ . '/../includes/footer.php';
