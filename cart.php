<?php
require __DIR__ . '/includes/functions.php';
need('buyer');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $qty = max(0, (int)($_POST['qty'] ?? 1)); $act = $_POST['action'] ?? '';
    if ($act === 'add') { $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + max(1, $qty); flash('Added to cart.'); }
    elseif ($act === 'update') { if ($qty > 0) $_SESSION['cart'][$id] = $qty; else unset($_SESSION['cart'][$id]); }
    elseif ($act === 'remove') unset($_SESSION['cart'][$id]);
    go('/cart.php');
}
$cart = $_SESSION['cart'] ?? []; $items = []; $total = 0;
if ($cart) {
    $in = implode(',', array_fill(0, count($cart), '?'));
    $s = db()->prepare("SELECT * FROM products WHERE id IN ($in)"); $s->execute(array_keys($cart)); $items = $s->fetchAll();
}
$title = 'Cart'; include __DIR__ . '/includes/header.php'; ?>
<h2>Shopping cart</h2>
<?php if (!$items): ?><p>Your cart is empty. <a href="<?= BASE ?>/">Continue shopping</a></p><?php else: ?>
<table><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach ($items as $i): $q = min($cart[$i['id']], $i['stock']); $sub = $q * $i['price']; $total += $sub; ?>
<tr><td><?= e($i['name']) ?></td><td><?= money($i['price']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $i['id'] ?>">
<input type="number" name="qty" value="<?= $q ?>" min="0" max="<?= $i['stock'] ?>" style="width:70px"> <button>Update</button></form></td>
<td><?= money($sub) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $i['id'] ?>"><button class="red">Remove</button></form></td></tr>
<?php endforeach; ?></table>
<h3>Total: <?= money($total) ?></h3><a class="btn" href="<?= BASE ?>/checkout.php">Checkout</a>
<?php endif; include __DIR__ . '/includes/footer.php';
