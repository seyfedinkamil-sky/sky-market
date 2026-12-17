<?php
require __DIR__ . '/includes/functions.php';
$st = db()->prepare('SELECT p.*, u.name vendor, c.name cat FROM products p JOIN users u ON u.id=p.vendor_id LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?');
$st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { http_response_code(404); die('Product not found'); }
$u = me(); $title = $p['name']; include __DIR__ . '/includes/header.php'; ?>
<div class="box detail">
  <img src="<?= img($p) ?>" alt="">
  <div>
    <h1><?= e($p['name']) ?></h1>
    <p><span class="tag"><?= e($p['cat'] ?? 'General') ?></span> Sold by <b><?= e($p['vendor']) ?></b></p>
    <h2><?= money($p['price']) ?></h2>
    <p><?= nl2br(e($p['description'])) ?></p>
    <p>In stock: <?= (int)$p['stock'] ?></p>
    <?php if ($u && $u['role'] === 'buyer' && $p['stock'] > 0): ?>
      <form method="post" action="<?= BASE ?>/cart.php"><?= csrf() ?>
        <input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <input type="number" name="qty" value="1" min="1" max="<?= $p['stock'] ?>" style="width:100px"> <button>Add to cart</button>
      </form>
    <?php elseif (!$u): ?><a class="btn" href="<?= BASE ?>/login.php">Login to buy</a><?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php';
