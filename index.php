<?php
require __DIR__ . '/includes/functions.php';
$q = trim($_GET['q'] ?? ''); $c = (int)($_GET['c'] ?? 0);
$sql = 'SELECT p.*, u.name vendor FROM products p JOIN users u ON u.id=p.vendor_id WHERE u.status="approved" AND p.stock>0';
$a = [];
if ($q !== '') { $sql .= ' AND p.name LIKE ?'; $a[] = "%$q%"; }
if ($c) { $sql .= ' AND p.category_id=?'; $a[] = $c; }
$st = db()->prepare($sql . ' ORDER BY p.id DESC'); $st->execute($a);
$ps = $st->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$title = 'Home'; include __DIR__ . '/includes/header.php'; ?>
<section class="hero"><h1>Shop everything under the SKY ☁️</h1><p>Hundreds of products from trusted local vendors — delivered to your door, pay cash on delivery.</p></section>
<div class="chips"><a href="<?= BASE ?>/" class="<?= !$c ? 'on' : '' ?>">All</a><?php foreach ($cats as $x): ?><a href="<?= BASE ?>/?c=<?= $x['id'] ?>" class="<?= $c == $x['id'] ? 'on' : '' ?>"><?= e($x['name']) ?></a><?php endforeach; ?></div>
<form class="row" method="get">
  <input name="q" placeholder="Search products..." value="<?= e($q) ?>">
  <select name="c"><option value="0">All categories</option>
    <?php foreach ($cats as $x): ?><option value="<?= $x['id'] ?>" <?= $c == $x['id'] ? 'selected' : '' ?>><?= e($x['name']) ?></option><?php endforeach; ?>
  </select><button>Search</button>
</form>
<div class="grid"><?php foreach ($ps as $p) card($p); ?></div>
<?php if (!$ps) echo '<p>No products found.</p>'; include __DIR__ . '/includes/footer.php';
