<?php require '../config.php'; need_admin(); $errs=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['hapus'])){
    try{ $pdo->prepare('DELETE FROM menus WHERE id=?')->execute([(int)$_POST['hapus']]); header('Location: menus.php'); exit; }
    catch(PDOException $x){ $errs[]='Menu sudah pernah dipesan, tidak bisa dihapus (nonaktifkan saja).'; }
  } else {
    $id=(int)($_POST['id']??0); $nama=trim($_POST['nama']??''); $cat=(int)($_POST['category_id']??0);
    $harga=(int)($_POST['harga']??0); $stok=(int)($_POST['stok']??-1); $ds=trim($_POST['deskripsi']??''); $tsd=isset($_POST['tersedia'])?1:0;
    if($nama==='') $errs[]='Nama wajib diisi.';
    if($cat<1) $errs[]='Kategori wajib dipilih.';
    if($harga<=0) $errs[]='Harga harus lebih dari 0.';
    if($stok<0) $errs[]='Stok tidak boleh negatif.';
    if(!$errs){
      if($id) $pdo->prepare('UPDATE menus SET category_id=?,nama=?,deskripsi=?,harga=?,stok=?,tersedia=? WHERE id=?')->execute([$cat,$nama,$ds,$harga,$stok,$tsd,$id]);
      else $pdo->prepare('INSERT INTO menus(category_id,nama,deskripsi,harga,stok,tersedia) VALUES(?,?,?,?,?,?)')->execute([$cat,$nama,$ds,$harga,$stok,$tsd]);
      header('Location: menus.php'); exit;
    }
  }
}
$edit=null; if(isset($_GET['edit'])){ $s=$pdo->prepare('SELECT * FROM menus WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$cats=$pdo->query('SELECT * FROM categories')->fetchAll();
$rows=$pdo->query('SELECT m.*,c.nama_kategori FROM menus m JOIN categories c ON c.id=m.category_id ORDER BY m.id DESC')->fetchAll();
include '../includes/header.php'; ?>
<h3>Kelola Menu</h3>
<?php foreach($errs as $m): ?><div class="alert alert-danger py-1"><?= e($m) ?></div><?php endforeach; ?>
<form method="post" class="row g-2 mb-4"><input type="hidden" name="id" value="<?= $edit['id']??'' ?>">
<div class="col-md-4"><input class="form-control" name="nama" placeholder="Nama menu" value="<?= e($edit['nama']??'') ?>"></div>
<div class="col-md-3"><select class="form-select" name="category_id"><option value="0">Kategori</option>
<?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($edit['category_id']??0)==$c['id']?'selected':'' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><input class="form-control" type="number" name="harga" placeholder="Harga" value="<?= e($edit['harga']??'') ?>"></div>
<div class="col-md-2"><input class="form-control" type="number" name="stok" placeholder="Stok" value="<?= e($edit['stok']??'') ?>"></div>
<div class="col-md-8"><input class="form-control" name="deskripsi" placeholder="Deskripsi" value="<?= e($edit['deskripsi']??'') ?>"></div>
<div class="col-md-2 pt-2"><label><input type="checkbox" name="tersedia" <?= ($edit['tersedia']??1)?'checked':'' ?>> Tersedia</label></div>
<div class="col-md-2"><button class="btn btn-success w-100"><?= $edit?'Simpan':'Tambah' ?></button></div></form>
<div class="table-responsive"><table class="table"><tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['nama_kategori']) ?></td><td><?= rp($r['harga']) ?></td><td><?= $r['stok'] ?></td>
<td><?= $r['tersedia']?'Tersedia':'Nonaktif' ?></td><td class="text-end">
<a class="btn btn-sm btn-warning" href="?edit=<?= $r['id'] ?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus?')"><button name="hapus" value="<?= $r['id'] ?>" class="btn btn-sm btn-danger">Hapus</button></form></td></tr><?php endforeach; ?></table></div>
<?php include '../includes/footer.php'; ?>
