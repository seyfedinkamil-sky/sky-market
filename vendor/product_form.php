<?php
require __DIR__ . '/../includes/functions.php';
$u = need('vendor'); $id = (int)($_GET['id'] ?? 0); $p = ['name' => '', 'description' => '', 'price' => '', 'stock' => '', 'category_id' => 0, 'image' => null];
if ($id) {
    $s = db()->prepare('SELECT * FROM products WHERE id=? AND vendor_id=?'); $s->execute([$id, $u['id']]); $p = $s->fetch();
    if (!$p) go('/vendor/');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name']); $d = trim($_POST['description']); $pr = (float)$_POST['price']; $stk = (int)$_POST['stock']; $c = (int)$_POST['category_id'];
    if ($n === '' || $pr <= 0 || $stk < 0) flash('Name, valid price and stock are required.');
    else {
        $im = upload_image($_FILES['image'] ?? []) ?? $p['image'];
        if ($id) db()->prepare('UPDATE products SET name=?,description=?,price=?,stock=?,category_id=?,image=? WHERE id=? AND vendor_id=?')->execute([$n, $d, $pr, $stk, $c ?: null, $im, $id, $u['id']]);
        else db()->prepare('INSERT INTO products(vendor_id,name,description,price,stock,category_id,image) VALUES(?,?,?,?,?,?,?)')->execute([$u['id'], $n, $d, $pr, $stk, $c ?: null, $im]);
        flash('Product saved.'); go('/vendor/');
    }
}
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$title = $id ? 'Edit product' : 'Add product'; include __DIR__ . '/../includes/header.php'; ?>
<form class="box narrow" method="post" enctype="multipart/form-data"><h2><?= e($title) ?></h2><?= csrf() ?>
<label>Name</label><input name="name" value="<?= e($p['name']) ?>" required>
<label>Description</label><textarea name="description" rows="4"><?= e($p['description']) ?></textarea>
<label>Price (ETB)</label><input type="number" step="0.01" name="price" value="<?= e($p['price']) ?>" required>
<label>Stock</label><input type="number" name="stock" value="<?= e($p['stock']) ?>" required>
<label>Category</label><select name="category_id"><option value="0">-- none --</option>
<?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $p['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
<label>Image (jpg/png/webp)</label><input type="file" name="image" accept="image/*"><button>Save</button></form>
<?php include __DIR__ . '/../includes/footer.php';
