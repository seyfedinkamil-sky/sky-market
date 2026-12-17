<?php $u = me(); ?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Shop') ?> | SKY Market</title>
<link rel="stylesheet" href="<?= BASE ?>/assets/style.css"></head><body>
<header class="nav"><a class="logo" href="<?= BASE ?>/">☁️ SKY <span>Market</span></a><nav>
<a href="<?= BASE ?>/">Shop</a>
<?php if (!$u): ?><a href="<?= BASE ?>/login.php">Login</a><a href="<?= BASE ?>/register.php">Register</a>
<?php else: ?>
<?php if ($u['role'] === 'buyer'): ?><a href="<?= BASE ?>/cart.php">Cart (<?= cart_count() ?>)</a><a href="<?= BASE ?>/orders.php">My Orders</a><?php endif; ?>
<?php if ($u['role'] === 'vendor'): ?><a href="<?= BASE ?>/vendor/">Dashboard</a><a href="<?= BASE ?>/vendor/orders.php">Orders</a><?php endif; ?>
<?php if ($u['role'] === 'admin'): ?><a href="<?= BASE ?>/admin/">Admin</a><?php endif; ?>
<a href="<?= BASE ?>/logout.php">Logout (<?= e($u['name']) ?>)</a>
<?php endif; ?></nav></header>
<main class="wrap"><?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
