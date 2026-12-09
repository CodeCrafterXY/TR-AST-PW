<?php require 'config.php'; $errs=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??''); $pw=$_POST['password']??'';
  if($nama==='') $errs[]='Nama wajib diisi.';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errs[]='Email tidak valid.';
  if(strlen($pw)<6) $errs[]='Password minimal 6 karakter.';
  if(!$errs){
    $c=$pdo->prepare('SELECT id FROM users WHERE email=?'); $c->execute([$email]);
    if($c->fetch()) $errs[]='Email sudah terdaftar.';
    else{
      $pdo->prepare("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,'user')")
          ->execute([$nama,$email,password_hash($pw,PASSWORD_DEFAULT)]);
      header('Location: '.BASE.'/login.php'); exit;
    }
  }
}
include 'includes/header.php'; ?>
<div class="col-md-5 mx-auto"><h3>Register</h3>
<?php foreach($errs as $m): ?><div class="alert alert-danger py-1"><?= e($m) ?></div><?php endforeach; ?>
<form method="post">
<input class="form-control mb-2" name="nama" placeholder="Nama" value="<?= e($_POST['nama']??'') ?>">
<input class="form-control mb-2" name="email" placeholder="Email" value="<?= e($_POST['email']??'') ?>">
<input class="form-control mb-2" type="password" name="password" placeholder="Password (min 6)">
<button class="btn btn-success w-100">Daftar</button></form></div>
<?php include 'includes/footer.php'; ?>
