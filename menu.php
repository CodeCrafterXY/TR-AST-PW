<?php require 'config.php'; need_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
  need_login();
  $id=(int)($_POST['menu_id']??0); $q=max(1,(int)($_POST['qty']??1));
  $s=$pdo->prepare('SELECT stok FROM menus WHERE id=? AND tersedia=1'); $s->execute([$id]); $m=$s->fetch();
  if($m){ $_SESSION['cart'][$id]=min($m['stok'], ($_SESSION['cart'][$id]??0)+$q); }
  header('Location: '.BASE.'/cart.php'); exit;
}
$q=trim($_GET['q']??''); $cat=(int)($_GET['cat']??0);
$sql='SELECT m.*,c.nama_kategori FROM menus m JOIN categories c ON c.id=m.category_id WHERE m.tersedia=1 AND m.nama LIKE ?';
$p=["%$q%"]; if($cat){ $sql.=' AND m.category_id=?'; $p[]=$cat; }
$st=$pdo->prepare($sql.' ORDER BY m.nama'); $st->execute($p); $menus=$st->fetchAll();
$cats=$pdo->query('SELECT * FROM categories')->fetchAll();
include 'includes/header.php'; ?>
<form class="row g-2 mb-4" method="get">
<div class="col-12 col-md-6"><input class="form-control" name="q" placeholder="Cari menu..." value="<?= e($q) ?>"></div>
<div class="col-12 col-md-4"><select class="form-select" name="cat"><option value="0">Semua kategori</option>
<?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat==$c['id']?'selected':'' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></div>
<div class="col-12 col-md-2"><button class="btn btn-success w-100">Cari</button></div></form>
<div class="row">
<?php foreach($menus as $m): ?>
<div class="col-12 col-sm-6 col-lg-4 mb-3"><div class="card h-100"><div class="card-body">
<span class="badge bg-secondary"><?= e($m['nama_kategori']) ?></span>
<h5 class="mt-2"><?= e($m['nama']) ?></h5><p class="text-muted"><?= e($m['deskripsi']) ?></p>
<p class="fw-bold"><?= rp($m['harga']) ?> <small class="text-muted">(stok <?= $m['stok'] ?>)</small></p>
<?php if($m['stok']>0): ?>
<form method="post" class="d-flex gap-2"><input type="hidden" name="menu_id" value="<?= $m['id'] ?>">
<input type="number" name="qty" value="1" min="1" max="<?= $m['stok'] ?>" class="form-control" style="width:80px">
<button class="btn btn-outline-success">+ Keranjang</button></form>
<?php else: ?><span class="text-danger">Habis</span><?php endif; ?>
</div></div></div>
<?php endforeach; if(!$menus): ?><p>Menu tidak ditemukan.</p><?php endif; ?></div>
<?php include 'includes/footer.php'; ?>
