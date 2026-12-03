<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_role(['admin','petugas']);$pageTitle='Data Anggota';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$username=trim($_POST['username']??'');$password=$_POST['password']??'';$email=trim($_POST['email']??'');
 if($name&&$username&&$password){try{$s=$pdo->prepare("INSERT INTO users(name,username,password,email,role) VALUES(?,?,?,?, 'anggota')");$s->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT),$email]);$msg='Anggota berhasil ditambahkan.';}catch(PDOException $e){$msg='Gagal menambahkan. Username mungkin sudah digunakan.';}}
}
$members=$pdo->query("SELECT id,name,username,email,created_at FROM users WHERE role='anggota' ORDER BY name")->fetchAll();include 'includes/header.php';
?>
<?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><h3>Tambah Anggota</h3></div><form method="post"><div class="form-grid"><div class="field"><label>Nama Lengkap</label><input name="name" required></div><div class="field"><label>Username</label><input name="username" required></div><div class="field"><label>Email</label><input type="email" name="email"></div><div class="field"><label>Password Awal</label><input type="password" name="password" required minlength="6"></div></div><div style="margin-top:15px"><button class="btn">Tambah Anggota</button></div></form></section>
<section class="panel"><div class="panel-head"><h3>Daftar Anggota (<?=count($members)?>)</h3></div><div class="toolbar"><div class="search-box"><?= icon('search',18) ?><input class="search" data-search="#memberTable" placeholder="Cari nama atau username..."></div></div><div class="table-wrap"><table id="memberTable"><thead><tr><th>NAMA</th><th>USERNAME</th><th>EMAIL</th><th>TERDAFTAR</th></tr></thead><tbody><?php foreach($members as $m):?><tr><td class="book-title"><?=e($m['name'])?></td><td><?=e($m['username'])?></td><td><?=e($m['email'])?></td><td><?=e($m['created_at'])?></td></tr><?php endforeach;?><?php if(!$members):?><tr><td colspan="4" class="empty">Belum ada anggota.</td></tr><?php endif;?></tbody></table></div></section>
<?php include 'includes/footer.php';?>
