<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$pageTitle='Katalog Buku'; $msg='';
// Otomatis menambah kolom sampul jika database lama belum punya
if(!$pdo->query("SHOW COLUMNS FROM books LIKE 'cover'")->fetch()){$pdo->exec("ALTER TABLE books ADD cover VARCHAR(255) NULL AFTER stock");}
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_role(['admin','petugas']);
 $action=$_POST['action']??'';
 if($action==='save'){
  $id=(int)($_POST['id']??0);$isbn=trim($_POST['isbn']??'');$title=trim($_POST['title']??'');$author=trim($_POST['author']??'');$publisher=trim($_POST['publisher']??'');$year=(int)($_POST['year']??0);$category=trim($_POST['category']??'');$stock=max(0,(int)($_POST['stock']??0));
  $old=null;if($id){$q=$pdo->prepare("SELECT cover FROM books WHERE id=?");$q->execute([$id]);$old=$q->fetchColumn()?:null;}
  $cover=$old;[$newCover,$err]=save_cover($_FILES['cover']??['error'=>UPLOAD_ERR_NO_FILE]);
  if($newCover){$cover=$newCover;}elseif(!empty($_POST['remove_cover'])){$cover=null;}
  if($err){$msg=$err;}
  elseif($title && $author){
   if($id){$s=$pdo->prepare("UPDATE books SET isbn=?,title=?,author=?,publisher=?,year=?,category=?,stock=?,cover=? WHERE id=?");$s->execute([$isbn,$title,$author,$publisher,$year?:null,$category,$stock,$cover,$id]);}
   else{$s=$pdo->prepare("INSERT INTO books(isbn,title,author,publisher,year,category,stock,cover) VALUES(?,?,?,?,?,?,?,?)");$s->execute([$isbn,$title,$author,$publisher,$year?:null,$category,$stock,$cover]);}
   if($old && $old!==$cover) delete_cover($old);
   $msg='Data buku berhasil disimpan.';
  }
 }
 if($action==='delete'){ $id=(int)$_POST['id'];$s=$pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id=?");$s->execute([$id]);if($s->fetchColumn()==0){$q=$pdo->prepare("SELECT cover FROM books WHERE id=?");$q->execute([$id]);$oc=$q->fetchColumn();$pdo->prepare("DELETE FROM books WHERE id=?")->execute([$id]);delete_cover($oc?:null);$msg='Buku berhasil dihapus.';}else{$msg='Buku memiliki riwayat transaksi sehingga tidak dapat dihapus.';} }
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM books WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$books=$pdo->query("SELECT * FROM books ORDER BY title")->fetchAll();include 'includes/header.php';
?>
<?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?>
<?php if(in_array(current_user()['role'],['admin','petugas'],true)): ?>
<section class="panel" id="form-buku"><div class="panel-head"><h3><?=$edit?'Ubah Data Buku':'Tambah Buku Baru'?></h3><?php if($edit):?><a class="btn btn-light" href="books.php">Batal</a><?php endif;?></div>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><div class="form-grid">
<div class="field"><label>ISBN</label><input name="isbn" value="<?=e($edit['isbn']??'')?>" placeholder="Contoh: 978-602-..."></div>
<div class="field"><label>Judul Buku *</label><input name="title" required value="<?=e($edit['title']??'')?>"></div>
<div class="field"><label>Penulis *</label><input name="author" required value="<?=e($edit['author']??'')?>"></div>
<div class="field"><label>Penerbit</label><input name="publisher" value="<?=e($edit['publisher']??'')?>"></div>
<div class="field"><label>Tahun Terbit</label><input type="number" name="year" min="1900" max="2100" value="<?=e($edit['year']??'')?>"></div>
<div class="field"><label>Kategori</label><input name="category" value="<?=e($edit['category']??'')?>" placeholder="Novel, Teknologi, Sejarah..."></div>
<div class="field"><label>Stok</label><input type="number" name="stock" min="0" value="<?=e($edit['stock']??0)?>"></div>
<div class="field field-wide"><label>Gambar Sampul Buku</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#coverPrev"><small class="muted">JPG, PNG, WEBP, atau GIF. Maksimal 2 MB. <?=$edit?'Kosongkan jika tidak ingin mengganti gambar.':''?></small>
<?php $cp=cover_path($edit['cover']??null);?><img id="coverPrev" class="cover-prev" alt="Pratinjau sampul" <?=$cp?'src="'.$cp.'"':'hidden'?>>
<?php if($cp):?><label class="check"><input type="checkbox" name="remove_cover" value="1"> Hapus gambar sampul (pakai sampul otomatis)</label><?php endif;?></div>
</div><div style="margin-top:16px"><button class="btn">Simpan Buku</button></div></form></section>
<?php endif;?>
<section class="panel"><div class="panel-head"><h3>Katalog Koleksi <span class="muted">(<?=count($books)?> judul)</span></h3><?php if(in_array(current_user()['role'],['admin','petugas'],true)):?><a class="btn" href="books.php#form-buku"><?= icon('plus',16) ?> Tambah Buku</a><?php endif;?></div>
<div class="toolbar"><div class="search-box"><?= icon('search',18) ?><input class="search" data-search="#bookGrid" data-items=".book-card" placeholder="Cari judul, penulis, kategori, ISBN..."></div></div>
<div class="book-grid" id="bookGrid">
<?php foreach($books as $b):?>
<article class="book-card">
 <?php $cu=cover_path($b['cover']??null);?>
 <?php if($cu):?><div class="book-cover has-img"><img src="<?=$cu?>" alt="Sampul <?=e($b['title'])?>" loading="lazy"></div>
 <?php else:?><div class="book-cover" style="<?=cover_style($b['title'])?>"><span class="cover-cat"><?=e($b['category']?:'Buku')?></span><strong><?=e($b['title'])?></strong><em><?=e($b['author'])?></em></div><?php endif;?>
 <div class="book-meta">
  <div class="book-name" title="<?=e($b['title'])?>"><?=e($b['title'])?></div>
  <div class="muted"><?=e($b['author'])?></div>
  <div class="muted small"><?=e($b['publisher'])?><?=$b['year']?' · '.e($b['year']):''?></div>
  <div class="muted small">ISBN <?=e($b['isbn']?:'-')?></div>
  <div class="book-foot"><span class="badge <?=$b['stock']>0?'green':'red'?>"><?=$b['stock']>0?'Stok '.e($b['stock']):'Habis'?></span>
  <?php if(in_array(current_user()['role'],['admin','petugas'],true)):?><div class="actions"><a class="btn btn-light btn-sm" href="?edit=<?=$b['id']?>" aria-label="Ubah"><?= icon('edit',15) ?></a><form method="post" onsubmit="return confirm('Hapus buku ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$b['id']?>"><button class="btn btn-danger btn-sm" aria-label="Hapus"><?= icon('trash',15) ?></button></form></div><?php endif;?></div>
 </div>
</article>
<?php endforeach;?>
</div>
<?php if(!$books):?><div class="empty">Belum ada data buku.</div><?php endif;?></section>
<?php include 'includes/footer.php';?>
