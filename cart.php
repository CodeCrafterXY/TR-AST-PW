<?php require 'config.php'; need_login(); $err='';
$cart=&$_SESSION['cart']; $cart=$cart??[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['hapus'])) unset($cart[(int)$_POST['hapus']]);
  if(isset($_POST['update'])) foreach(($_POST['qty']??[]) as $id=>$n){ $n=(int)$n; if($n>0) $cart[(int)$id]=$n; else unset($cart[(int)$id]); }
  if(isset($_POST['checkout'])){
    if(!$cart) $err='Keranjang kosong.';
    else try{
      $pdo->beginTransaction(); $total=0; $rows=[];
      foreach($cart as $id=>$n){
        $s=$pdo->prepare('SELECT * FROM menus WHERE id=? FOR UPDATE'); $s->execute([$id]); $m=$s->fetch();
        if(!$m||!$m['tersedia']||$m['stok']<$n) throw new Exception('Stok tidak cukup: '.($m['nama']??'menu'));
        $rows[]=[$m,$n]; $total+=$m['harga']*$n;
      }
      $pdo->prepare('INSERT INTO orders(user_id,total,catatan) VALUES(?,?,?)')
          ->execute([$_SESSION['user']['id'],$total,substr(trim($_POST['catatan']??''),0,255)]);
      $oid=$pdo->lastInsertId();
      foreach($rows as [$m,$n]){
        $pdo->prepare('INSERT INTO order_items(order_id,menu_id,jumlah,harga_satuan) VALUES(?,?,?,?)')->execute([$oid,$m['id'],$n,$m['harga']]);
        $pdo->prepare('UPDATE menus SET stok=stok-? WHERE id=?')->execute([$n,$m['id']]);
      }
      $pdo->commit(); $cart=[]; header('Location: '.BASE.'/orders.php'); exit;
    }catch(Exception $x){ $pdo->rollBack(); $err=$x->getMessage(); }
  }
}
$items=[]; $total=0;
foreach($cart as $id=>$n){ $s=$pdo->prepare('SELECT * FROM menus WHERE id=?'); $s->execute([$id]); if($m=$s->fetch()){ $m['n']=$n; $items[]=$m; $total+=$m['harga']*$n; } }
include 'includes/header.php'; ?>
<h3>Keranjang</h3>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if(!$items): ?><p>Keranjang kosong. <a href="menu.php">Lihat menu</a></p><?php else: ?>
<form method="post"><table class="table"><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $m): ?><tr><td><?= e($m['nama']) ?></td><td><?= rp($m['harga']) ?></td>
<td><input type="number" min="0" name="qty[<?= $m['id'] ?>]" value="<?= $m['n'] ?>" class="form-control" style="width:90px"></td>
<td><?= rp($m['harga']*$m['n']) ?></td>
<td><button name="hapus" value="<?= $m['id'] ?>" class="btn btn-sm btn-danger">Hapus</button></td></tr><?php endforeach; ?>
<tr><th colspan="3">Total</th><th colspan="2"><?= rp($total) ?></th></tr></table>
<textarea name="catatan" class="form-control mb-2" placeholder="Catatan (opsional)"></textarea>
<button name="update" class="btn btn-secondary">Update Jumlah</button>
<button name="checkout" class="btn btn-success">Checkout</button></form>
<?php endif; include 'includes/footer.php'; ?>
