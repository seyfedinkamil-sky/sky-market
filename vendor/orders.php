<?php
require __DIR__ . '/../includes/functions.php';
$u = need('vendor');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = in_array($_POST['status'], ['pending', 'shipped', 'delivered', 'cancelled']) ? $_POST['status'] : 'pending';
    db()->prepare('UPDATE order_items SET status=? WHERE id=? AND vendor_id=?')->execute([$st, (int)$_POST['id'], $u['id']]);
    flash('Status updated.'); go('/vendor/orders.php');
}
$s = db()->prepare('SELECT oi.*, o.address, o.created_at, p.name, b.name buyer FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN products p ON p.id=oi.product_id JOIN users b ON b.id=o.user_id WHERE oi.vendor_id=? ORDER BY oi.id DESC');
$s->execute([$u['id']]); $rows = $s->fetchAll();
$title = 'Vendor Orders'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Orders for my products</h2>
<table><tr><th>#</th><th>Product</th><th>Qty</th><th>Total</th><th>Buyer / Address</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['order_id'] ?></td><td><?= e($r['name']) ?></td><td><?= $r['qty'] ?></td><td><?= money($r['qty'] * $r['price']) ?></td>
<td><?= e($r['buyer']) ?><br><small><?= e($r['address']) ?></small></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status">
<?php foreach (['pending', 'shipped', 'delivered', 'cancelled'] as $x): ?><option <?= $r['status'] === $x ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select> <button>Save</button></form></td></tr><?php endforeach; ?>
</table><?php include __DIR__ . '/../includes/footer.php';
