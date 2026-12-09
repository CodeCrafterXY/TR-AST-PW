<?php require '../config.php'; need_admin();
$statuses=['menunggu','diproses','siap','selesai','dibatalkan'];
if($_SERVER['REQUEST_METHOD']==='POST' && in_array($_POST['status']??'',$statuses,true)){
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],(int)$_POST['id']]);
  header('Location: orders.php'); exit;
}
$rows=$pdo->query("SELECT o.*,u.nama,(SELECT GROUP_CONCAT(CONCAT(m.nama,' x',i.jumlah) SEPARATOR ', ') FROM order_items i JOIN menus m ON m.id=i.menu_id WHERE i.order_id=o.id) AS item
 FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
include '../includes/header.php'; ?>
<h3>Kelola Pesanan</h3>
<div class="table-responsive"><table class="table"><tr><th>#</th><th>Pemesan</th><th>Item</th><th>Pengambilan</th><th>Catatan</th><th>Total</th><th>Status</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['item']) ?></td>
<td><?= $r['metode']==='antar'?'<span class="badge bg-primary">Antar</span> '.e($r['kelas']):'<span class="badge bg-secondary">Ambil sendiri</span>' ?></td>
<td><?= e($r['catatan']) ?></td><td><?= rp($r['total']) ?></td><td>
<form method="post" class="d-flex gap-1"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<select name="status" class="form-select form-select-sm"><?php foreach($statuses as $s): ?><option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
<button class="btn btn-sm btn-success">Ubah</button></form></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/footer.php'; ?>
