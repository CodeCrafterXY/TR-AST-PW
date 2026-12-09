<!doctype html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kantin Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>img,table{max-width:100%}body{overflow-x:hidden}</style></head><body>
<nav class="navbar navbar-expand-md navbar-dark bg-success mb-4"><div class="container">
<a class="navbar-brand" href="<?= BASE ?>/index.php">Kantin Online</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navUtama"><div class="navbar-nav ms-auto">
<?php $u=$_SESSION['user']??null; if(!$u): ?>
 <a class="nav-link" href="<?= BASE ?>/login.php">Login</a><a class="nav-link" href="<?= BASE ?>/register.php">Register</a>
<?php elseif($u['role']==='admin'): ?>
 <a class="nav-link" href="<?= BASE ?>/admin/index.php">Dashboard</a>
 <a class="nav-link" href="<?= BASE ?>/admin/menus.php">Menu</a>
 <a class="nav-link" href="<?= BASE ?>/admin/categories.php">Kategori</a>
 <a class="nav-link" href="<?= BASE ?>/admin/orders.php">Pesanan</a>
 <a class="nav-link" href="<?= BASE ?>/logout.php">Logout (<?= e($u['nama']) ?>)</a>
<?php else: ?>
 <a class="nav-link" href="<?= BASE ?>/menu.php">Menu</a>
 <a class="nav-link" href="<?= BASE ?>/cart.php">Keranjang (<?= array_sum($_SESSION['cart']??[]) ?>)</a>
 <a class="nav-link" href="<?= BASE ?>/orders.php">Pesanan Saya</a>
 <a class="nav-link" href="<?= BASE ?>/logout.php">Logout (<?= e($u['nama']) ?>)</a>
<?php endif; ?>
</div></div></div></nav><div class="container">
