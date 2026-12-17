<?php
require __DIR__ . '/includes/functions.php';
$u = need('buyer'); $cart = $_SESSION['cart'] ?? [];
if (!$cart) go('/cart.php');
$in = implode(',', array_fill(0, count($cart), '?'));
$s = db()->prepare("SELECT * FROM products WHERE id IN ($in)"); $s->execute(array_keys($cart)); $items = $s->fetchAll();
$total = 0; foreach ($items as $i) $total += $i['price'] * $cart[$i['id']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $addr = trim($_POST['address'] ?? '');
    if ($addr === '') flash('Please enter delivery address.');
    else {
        $pdo = db(); $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO orders(user_id,total,address) VALUES(?,?,?)')->execute([$u['id'], $total, $addr]);
            $oid = $pdo->lastInsertId();
            foreach ($items as $i) {
                $q = (int)$cart[$i['id']];
                $up = $pdo->prepare('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?'); $up->execute([$q, $i['id'], $q]);
                if ($up->rowCount() === 0) throw new Exception('Out of stock: ' . $i['name']);
                $pdo->prepare('INSERT INTO order_items(order_id,product_id,vendor_id,qty,price) VALUES(?,?,?,?,?)')
                    ->execute([$oid, $i['id'], $i['vendor_id'], $q, $i['price']]);
            }
            $pdo->commit(); unset($_SESSION['cart']); flash('Order placed successfully!'); go('/orders.php');
        } catch (Exception $x) { $pdo->rollBack(); flash($x->getMessage()); go('/cart.php'); }
    }
}
$title = 'Checkout'; include __DIR__ . '/includes/header.php'; ?>
<form class="box narrow" method="post"><h2>Checkout</h2><?= csrf() ?>
<p>Total: <b><?= money($total) ?></b> (Cash on delivery)</p>
<label>Delivery address</label><textarea name="address" rows="3" required></textarea><button>Place order</button></form>
<?php include __DIR__ . '/includes/footer.php';
