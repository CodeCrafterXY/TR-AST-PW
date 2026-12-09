<?php
require 'config.php';
if (empty($_SESSION['user'])) { header('Location: '.BASE.'/login.php'); exit; }
header('Location: '.BASE.($_SESSION['user']['role']==='admin' ? '/admin/index.php' : '/menu.php'));
exit;
