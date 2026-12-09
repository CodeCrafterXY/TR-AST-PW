<?php require '../config.php'; need_admin();
$n=fn($sql)=>$pdo->query($sql)->fetchColumn();
include '../includes/header.php'; ?>
<h3>Dashboard Admin</h3><div class="row text-center">
<?php foreach(['Menu'=>'SELECT COUNT(*) FROM menus','Pesanan hari ini'=>'SELECT COUNT(*) FROM orders WHERE DATE(tanggal)=CURDATE()',
 'Pesanan menunggu'=>"SELECT COUNT(*) FROM orders WHERE status='menunggu'","User"=>"SELECT COUNT(*) FROM users WHERE role='user'"] as $l=>$q): ?>
<div class="col-md-3"><div class="card mb-3"><div class="card-body"><h2><?= $n($q) ?></h2><?= $l ?></div></div></div>
<?php endforeach; ?></div>
<?php include '../includes/footer.php'; ?>
