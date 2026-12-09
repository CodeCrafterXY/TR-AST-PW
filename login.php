<?php require 'config.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $s=$pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([trim($_POST['email']??'')]); $u=$s->fetch();
  if($u && password_verify($_POST['password']??'', $u['password'])){
    session_regenerate_id(true);
    $_SESSION['user']=['id'=>$u['id'],'nama'=>$u['nama'],'role'=>$u['role']];
    header('Location: '.BASE.($u['role']==='admin'?'/admin/index.php':'/menu.php')); exit;
  }
  $err='Email atau password salah.';
}
include 'includes/header.php'; ?>
<div class="col-md-5 mx-auto"><h3>Login</h3>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post">
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-success w-100">Masuk</button></form></div>
<?php include 'includes/footer.php'; ?>
