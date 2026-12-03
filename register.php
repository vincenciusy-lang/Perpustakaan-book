<?php
require_once 'config/database.php'; require_once 'includes/auth.php';
if(!empty($_SESSION['user'])){header('Location: index.php');exit;}
$error='';
$name=trim($_POST['name']??''); $username=trim($_POST['username']??''); $email=trim($_POST['email']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
 if($name===''||$username===''||$password===''){ $error='Nama, username, dan password wajib diisi.'; }
 elseif(!preg_match('/^[A-Za-z0-9_.]{3,30}$/',$username)){ $error='Username 3–30 karakter: huruf, angka, titik, atau garis bawah.'; }
 elseif($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL)){ $error='Format email tidak valid.'; }
 elseif(strlen($password)<6){ $error='Password minimal 6 karakter.'; }
 elseif($password!==$confirm){ $error='Konfirmasi password tidak sama.'; }
 else{
  $c=$pdo->prepare("SELECT id FROM users WHERE username=? LIMIT 1");$c->execute([$username]);
  if($c->fetch()){ $error='Username sudah digunakan. Pilih username lain.'; }
  else{
   // Pendaftaran publik selalu berperan sebagai anggota
   $s=$pdo->prepare("INSERT INTO users(name,username,password,email,role) VALUES(?,?,?,?, 'anggota')");
   $s->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT),$email!==''?$email:null]);
   header('Location: login.php?registered=1');exit;
  }
 }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - Perpustakaan Online</title>
<link rel="icon" type="image/svg+xml" href="assets/img/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page">
<main class="login-wrap">
  <section class="login-art" aria-hidden="true">
    <img src="assets/img/login-library.svg" alt="">
    <div class="login-art__text">
      <span class="chip">Perpustakaan Digital</span>
      <h2>Mulai petualangan<br>membacamu hari ini.</h2>
      <p>Daftar sebagai anggota untuk meminjam buku dan memantau riwayat peminjaman.</p>
    </div>
  </section>

  <section class="login-card">
    <div class="login-brand"><img src="assets/img/logo.svg" alt="" width="42" height="42"><span>Perpus<span class="brand-light">Online</span></span></div>
    <h1>Buat akun baru</h1>
    <p class="login-sub">Isi data berikut untuk menjadi anggota perpustakaan.</p>
    <?php if($error): ?><div class="alert error" role="alert"><?=e($error)?></div><?php endif; ?>
    <form method="post" autocomplete="on">
      <div class="field icon-field"><label for="name">Nama Lengkap</label><span><?= icon('user',18) ?><input id="name" name="name" required autofocus placeholder="Nama lengkap" value="<?=e($name)?>"></span></div>
      <div class="field icon-field"><label for="username">Username</label><span><?= icon('user',18) ?><input id="username" name="username" required minlength="3" maxlength="30" placeholder="Pilih username" value="<?=e($username)?>"></span></div>
      <div class="field icon-field"><label for="email">Email (opsional)</label><span><?= icon('user',18) ?><input id="email" type="email" name="email" placeholder="nama@email.com" value="<?=e($email)?>"></span></div>
      <div class="field icon-field"><label for="password">Password</label><span><?= icon('lock',18) ?><input id="password" type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"></span></div>
      <div class="field icon-field"><label for="confirm">Konfirmasi Password</label><span><?= icon('lock',18) ?><input id="confirm" type="password" name="confirm" required minlength="6" placeholder="Ulangi password"></span></div>
      <button class="btn btn-lg">Daftar <?= icon('arrow',18) ?></button>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </section>
</main>
</body></html>
