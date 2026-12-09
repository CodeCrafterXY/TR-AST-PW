<?php require '../config.php'; need_admin(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=trim($_POST['nama']??''); $id=(int)($_POST['id']??0);
  if(isset($_POST['hapus'])){
    try{ $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)$_POST['hapus']]); }
    catch(PDOException $x){ $err='Kategori masih dipakai oleh menu, tidak bisa dihapus.'; }
  } elseif($nama==='') $err='Nama kategori wajib diisi.';
  elseif($id) $pdo->prepare('UPDATE categories SET nama_kategori=? WHERE id=?')->execute([$nama,$id]);
  else $pdo->prepare('INSERT INTO categories(nama_kategori) VALUES(?)')->execute([$nama]);
  if(!$err){ header('Location: categories.php'); exit; }
}
$edit=null; if(isset($_GET['edit'])){ $s=$pdo->prepare('SELECT * FROM categories WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$rows=$pdo->query('SELECT * FROM categories')->fetchAll();
include '../includes/header.php'; ?>
<h3>Kelola Kategori</h3>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="d-flex gap-2 mb-3"><input type="hidden" name="id" value="<?= $edit['id']??'' ?>">
<input class="form-control" name="nama" placeholder="Nama kategori" value="<?= e($edit['nama_kategori']??'') ?>">
<button class="btn btn-success"><?= $edit?'Simpan':'Tambah' ?></button></form>
<table class="table"><?php foreach($rows as $r): ?><tr><td><?= e($r['nama_kategori']) ?></td><td class="text-end">
<a class="btn btn-sm btn-warning" href="?edit=<?= $r['id'] ?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus?')"><button name="hapus" value="<?= $r['id'] ?>" class="btn btn-sm btn-danger">Hapus</button></form>
</td></tr><?php endforeach; ?></table>
<?php include '../includes/footer.php'; ?>
