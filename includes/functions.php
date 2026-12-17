<?php
require_once __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['t'], $_POST['t'] ?? '')) die('Invalid CSRF token');

function db() {
    static $p;
    if (!$p) $p = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    return $p;
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf() { return '<input type="hidden" name="t" value="' . $_SESSION['t'] . '">'; }
function me() { return $_SESSION['user'] ?? null; }
function go($u) { header('Location: ' . BASE . $u); exit; }
function need($role = null) {
    $u = me();
    if (!$u) go('/login.php');
    if ($role && $u['role'] !== $role) go('/');
    return $u;
}
function flash($m = null) {
    if ($m !== null) { $_SESSION['f'] = $m; return; }
    $x = $_SESSION['f'] ?? ''; unset($_SESSION['f']); return $x;
}
function money($n) { return number_format((float)$n, 2) . ' ETB'; }
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
function img($p) { return $p['image'] ? BASE . '/uploads/' . e($p['image']) : BASE . '/assets/noimg.svg'; }
function upload_image($f) {
    if (empty($f['name']) || $f['error'] !== 0) return null;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return null;
    $n = uniqid('p_') . '.' . $ext;
    move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $n);
    return $n;
}
function card($p) { ?>
    <a class="card" href="<?= BASE ?>/product.php?id=<?= (int)$p['id'] ?>">
        <img src="<?= img($p) ?>" alt="">
        <h3><?= e($p['name']) ?></h3>
        <small>by <?= e($p['vendor'] ?? '') ?></small>
        <b><?= money($p['price']) ?></b>
    </a>
<?php }
function stat_card($icon, $v, $l, $c) { return "<div class='stat $c'><span>$icon</span><b>$v</b><small>$l</small></div>"; }
function chart($rows) {
    if (!$rows) return '<p>No sales yet.</p>';
    $rows = array_reverse($rows); $m = max(array_column($rows, 's')) ?: 1; $h = '<div class="chart">';
    foreach ($rows as $r) $h .= '<div class="bar"><em>' . number_format($r['s']) . '</em><i style="height:' . round($r['s'] / $m * 100) . '%"></i><small>' . e(substr($r['d'], 5)) . '</small></div>';
    return $h . '</div>';
}
