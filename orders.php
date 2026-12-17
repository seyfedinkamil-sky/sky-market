<?php
require __DIR__ . '/includes/functions.php';
$u = need('buyer');
$s = db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC'); $s->execute([$u['id']]); $orders = $s->fetchAll();
$title = 'My Orders'; include __DIR__ . '/includes/header.php'; ?>
<h2>My orders</h2>
<?php foreach ($orders as $o): ?>
<div class="box"><b>Order #<?= $o['id'] ?></b> — <?= e($o['created_at']) ?> — <?= money($o['total']) ?><br><small><?= e($o['address']) ?></small>
<?php $s = db()->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?'); $s->execute([$o['id']]); ?>
<table><tr><th>Product</th><th>Qty</th><th>Price</th><th>Status</th></tr>
<?php foreach ($s->fetchAll() as $i): ?><tr><td><?= e($i['name']) ?></td><td><?= $i['qty'] ?></td><td><?= money($i['price']) ?></td><td><span class="tag"><?= e($i['status']) ?></span></td></tr><?php endforeach; ?>
</table></div>
<?php endforeach; if (!$orders) echo '<p>No orders yet.</p>'; include __DIR__ . '/includes/footer.php';
