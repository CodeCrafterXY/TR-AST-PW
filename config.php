<?php
session_start();
define('BASE', '/TR-AST-PW'); // sesuaikan dengan nama folder di C:\laragon\www
$pdo = new PDO('mysql:host=localhost;dbname=kantin;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES); }
function rp($n){ return 'Rp '.number_format($n,0,',','.'); }
function need_login(){ if(empty($_SESSION['user'])){ header('Location: '.BASE.'/login.php'); exit; } }
function need_admin(){ need_login(); if($_SESSION['user']['role']!=='admin'){ http_response_code(403); exit('403 - Akses ditolak'); } }
