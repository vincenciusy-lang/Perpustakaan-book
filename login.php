<?php
require_once 'config/database.php'; require_once 'includes/auth.php';
if(!empty($_SESSION['user'])){header('Location: index.php');exit;}
$error='';
$success=isset($_GET['registered'])?'Pendaftaran berhasil. Silakan masuk dengan akun Anda.':'';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 $stmt=$pdo->prepare("SELECT id,name,username,password,role FROM users WHERE username=? LIMIT 1");$stmt->execute([$username]);$u=$stmt->fetch();
 if($u && password_verify($password,$u['password'])){session_regenerate_id(true);unset($u['password']);$_SESSION['user']=$u;header('Location: index.php');exit;}
 $error='Username atau password tidak sesuai.';
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Perpustakaan Online</title>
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
      <h2>Tempat cerita<br>menemukan pembacanya.</h2>
      <p>Kelola koleksi, anggota, dan peminjaman buku dalam satu tempat yang rapi.</p>
    </div>
  </section>

  <section class="login-card">
    <div class="login-brand"><img src="assets/img/logo.svg" alt="" width="42" height="42"><span>Perpus<span class="brand-light">Online</span></span></div>
    <h1>Selamat datang kembali</h1>
    <p class="login-sub">Masuk untuk mengakses layanan perpustakaan.</p>
    <?php if($success): ?><div class="alert" role="status"><?=e($success)?></div><?php endif; ?>
    <?php if($error): ?><div class="alert error" role="alert"><?=e($error)?></div><?php endif; ?>
    <form method="post" autocomplete="on">
      <div class="field icon-field"><label for="username">Username</label><span><?= icon('user',18) ?><input id="username" name="username" required autofocus placeholder="Masukkan username" value="<?=e($_POST['username']??'')?>"></span></div>
      <div class="field icon-field"><label for="password">Password</label><span><?= icon('lock',18) ?><input id="password" type="password" name="password" required placeholder="Masukkan password"></span></div>
      <button class="btn btn-lg">Masuk ke aplikasi <?= icon('arrow',18) ?></button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
  </section>
</main>
</body></html>
