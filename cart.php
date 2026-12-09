<?php require 'config.php'; need_login(); $err='';
$cart=&$_SESSION['cart']; $cart=$cart??[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['hapus'])) unset($cart[(int)$_POST['hapus']]);
  if(isset($_POST['update'])) foreach(($_POST['qty']??[]) as $id=>$n){ $n=(int)$n; if($n>0) $cart[(int)$id]=$n; else unset($cart[(int)$id]); }
  if(isset($_POST['checkout'])){
    if(!$cart) $err='Keranjang kosong.';
    else try{
      $metode=$_POST['metode']??''; $kelas=trim($_POST['kelas']??'');
      if(!in_array($metode,['ambil','antar'],true)) throw new Exception('Pilih ambil sendiri atau diantar ke kelas.');
      if($metode==='antar' && $kelas==='') throw new Exception('Isi kelas tujuan pengantaran.');
      $kelas=$metode==='antar'?mb_substr($kelas,0,50):null;
      $pdo->beginTransaction(); $total=0; $rows=[];
      foreach($cart as $id=>$n){
        $s=$pdo->prepare('SELECT * FROM menus WHERE id=? FOR UPDATE'); $s->execute([$id]); $m=$s->fetch();
        if(!$m||!$m['tersedia']||$m['stok']<$n) throw new Exception('Stok tidak cukup: '.($m['nama']??'menu'));
        $rows[]=[$m,$n]; $total+=$m['harga']*$n;
      }
      $pdo->prepare('INSERT INTO orders(user_id,total,catatan,metode,kelas) VALUES(?,?,?,?,?)')
          ->execute([$_SESSION['user']['id'],$total,mb_substr(trim($_POST['catatan']??''),0,255),$metode,$kelas]);
      $oid=$pdo->lastInsertId();
      foreach($rows as [$m,$n]){
        $pdo->prepare('INSERT INTO order_items(order_id,menu_id,jumlah,harga_satuan) VALUES(?,?,?,?)')->execute([$oid,$m['id'],$n,$m['harga']]);
        $pdo->prepare('UPDATE menus SET stok=stok-? WHERE id=?')->execute([$n,$m['id']]);
      }
      $pdo->commit(); $cart=[]; header('Location: '.BASE.'/orders.php'); exit;
    }catch(Exception $x){ if($pdo->inTransaction()) $pdo->rollBack(); $err=$x->getMessage(); }
  }
}
$items=[]; $total=0;
foreach($cart as $id=>$n){ $s=$pdo->prepare('SELECT * FROM menus WHERE id=?'); $s->execute([$id]); if($m=$s->fetch()){ $m['n']=$n; $items[]=$m; $total+=$m['harga']*$n; } }
$metode=($_POST['metode']??'ambil')==='antar'?'antar':'ambil'; $kelasVal=trim($_POST['kelas']??'');
include 'includes/header.php'; ?>
<h3>Keranjang</h3>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if(!$items): ?><p>Keranjang kosong. <a href="menu.php">Lihat menu</a></p><?php else: ?>
<form method="post"><div class="table-responsive"><table class="table align-middle"><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $m): ?><tr><td><?= e($m['nama']) ?></td><td><?= rp($m['harga']) ?></td>
<td><input type="number" min="0" name="qty[<?= $m['id'] ?>]" value="<?= $m['n'] ?>" class="form-control" style="width:90px"></td>
<td><?= rp($m['harga']*$m['n']) ?></td>
<td><button name="hapus" value="<?= $m['id'] ?>" formnovalidate class="btn btn-sm btn-danger">Hapus</button></td></tr><?php endforeach; ?>
<tr><th colspan="3">Total</th><th colspan="2"><?= rp($total) ?></th></tr></table></div>
<div class="mb-3"><label class="form-label fw-semibold">Pengambilan pesanan</label>
<div class="form-check"><input class="form-check-input" type="radio" name="metode" id="mAmbil" value="ambil" <?= $metode=='ambil'?'checked':'' ?>>
<label class="form-check-label" for="mAmbil">Ambil sendiri di kantin</label></div>
<div class="form-check"><input class="form-check-input" type="radio" name="metode" id="mAntar" value="antar" <?= $metode=='antar'?'checked':'' ?>>
<label class="form-check-label" for="mAntar">Diantar ke kelas</label></div></div>
<div class="mb-3" id="kelasBox"><label class="form-label" for="kelas">Kelas tujuan</label>
<input class="form-control" id="kelas" name="kelas" maxlength="50" placeholder="Contoh: 400/Ruang 400" value="<?= e($kelasVal) ?>"></div>
<textarea name="catatan" class="form-control mb-3" placeholder="Catatan (opsional)"><?= e($_POST['catatan']??'') ?></textarea>
<div class="d-grid d-sm-flex gap-2"><button name="update" formnovalidate class="btn btn-secondary">Update Jumlah</button>
<button name="checkout" class="btn btn-success">Checkout</button></div></form>
<script>
const antar=document.getElementById('mAntar'),box=document.getElementById('kelasBox'),kelas=document.getElementById('kelas');
function toggleKelas(){const on=antar.checked;box.style.display=on?'':'none';kelas.required=on;}
document.querySelectorAll('input[name=metode]').forEach(r=>r.addEventListener('change',toggleKelas));toggleKelas();
</script>
<?php endif; include 'includes/footer.php'; ?>
