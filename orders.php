<?php require 'config.php'; need_login();
$s=$pdo->prepare("SELECT o.*,(SELECT GROUP_CONCAT(CONCAT(m.nama,' x',i.jumlah) SEPARATOR ', ') FROM order_items i JOIN menus m ON m.id=i.menu_id WHERE i.order_id=o.id) AS item
 FROM orders o WHERE o.user_id=? ORDER BY o.id DESC");
$s->execute([$_SESSION['user']['id']]); $rows=$s->fetchAll();
$warna=['menunggu'=>'secondary','diproses'=>'warning','siap'=>'info','selesai'=>'success','dibatalkan'=>'danger'];
include 'includes/header.php'; ?>
<h3>Pesanan Saya</h3>
<div class="table-responsive"><table class="table"><tr><th>#</th><th>Tanggal</th><th>Item</th><th>Pengambilan</th><th>Total</th><th>Status</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td class="text-nowrap"><?= e($r['tanggal']) ?></td><td><?= e($r['item']) ?></td>
<td><?= $r['metode']==='antar'?'Diantar ke '.e($r['kelas']):'Ambil sendiri' ?></td>
<td class="text-nowrap"><?= rp($r['total']) ?></td><td><span class="badge bg-<?= $warna[$r['status']] ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></table></div>
<?php include 'includes/footer.php'; ?>
