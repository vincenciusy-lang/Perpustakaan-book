<?php
require_once 'config/database.php';require_once 'includes/auth.php';require_login();$pageTitle='Peminjaman & Pengembalian';$msg='';$role=current_user()['role'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_role(['admin','petugas']);$action=$_POST['action']??'';
 if($action==='borrow'){
  $uid=(int)($_POST['user_id']??0);$bid=(int)($_POST['book_id']??0);$days=max(1,min(30,(int)($_POST['days']??7)));
  try{$pdo->beginTransaction();$s=$pdo->prepare("SELECT stock FROM books WHERE id=? FOR UPDATE");$s->execute([$bid]);$book=$s->fetch();if(!$book||$book['stock']<1)throw new Exception('Stok buku tidak tersedia.');$pdo->prepare("UPDATE books SET stock=stock-1 WHERE id=?")->execute([$bid]);$pdo->prepare("INSERT INTO loans(user_id,book_id,loan_date,due_date,status) VALUES(?,?,CURDATE(),DATE_ADD(CURDATE(), INTERVAL ? DAY),'dipinjam')")->execute([$uid,$bid,$days]);$pdo->commit();$msg='Peminjaman berhasil dicatat.';}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$msg=$e->getMessage();}
 }
 if($action==='return'){
  $id=(int)$_POST['id'];$pdo->beginTransaction();$s=$pdo->prepare("SELECT book_id FROM loans WHERE id=? AND status='dipinjam' FOR UPDATE");$s->execute([$id]);$loan=$s->fetch();if($loan){$pdo->prepare("UPDATE loans SET status='dikembalikan',return_date=CURDATE() WHERE id=?")->execute([$id]);$pdo->prepare("UPDATE books SET stock=stock+1 WHERE id=?")->execute([$loan['book_id']]);$msg='Buku berhasil dikembalikan.';}else{$msg='Transaksi tidak ditemukan atau sudah selesai.';}$pdo->commit();
 }
}
$mine=$role==='anggota';$members=$pdo->query("SELECT id,name FROM users WHERE role='anggota' ORDER BY name")->fetchAll();$books=$pdo->query("SELECT id,title,stock FROM books WHERE stock>0 ORDER BY title")->fetchAll();
$sql="SELECT l.*,u.name member_name,b.title book_title FROM loans l JOIN users u ON l.user_id=u.id JOIN books b ON l.book_id=b.id ".($mine?"WHERE l.user_id=".(int)current_user()['id']:"")." ORDER BY l.id DESC";
$loans=$pdo->query($sql)->fetchAll();include 'includes/header.php';
?>
<?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?>
<?php if(!$mine):?><section class="panel"><div class="panel-head"><h3>Catat Peminjaman Baru</h3></div><form method="post"><input type="hidden" name="action" value="borrow"><div class="form-grid"><div class="field"><label>Anggota</label><select name="user_id" required><option value="">Pilih anggota</option><?php foreach($members as $m):?><option value="<?=$m['id']?>"><?=e($m['name'])?></option><?php endforeach;?></select></div><div class="field"><label>Buku</label><select name="book_id" required><option value="">Pilih buku</option><?php foreach($books as $b):?><option value="<?=$b['id']?>"><?=e($b['title'])?> (stok <?=$b['stock']?>)</option><?php endforeach;?></select></div><div class="field"><label>Lama Pinjam (hari)</label><input type="number" name="days" min="1" max="30" value="7" required></div></div><div style="margin-top:15px"><button class="btn">Simpan Peminjaman</button></div></form></section><?php endif;?>
<section class="panel"><div class="panel-head"><h3><?= $mine?'Peminjaman Saya':'Daftar Transaksi' ?></h3></div><div class="toolbar"><div class="search-box"><?= icon('search',18) ?><input class="search" data-search="#loanTable" placeholder="Cari anggota atau judul buku..."></div></div><div class="table-wrap"><table id="loanTable"><thead><tr><th>ANGGOTA</th><th>JUDUL BUKU</th><th>TGL PINJAM</th><th>JATUH TEMPO</th><th>TGL KEMBALI</th><th>STATUS</th><?php if(!$mine):?><th>AKSI</th><?php endif;?></tr></thead><tbody>
<?php foreach($loans as $l):?><tr><td><?=e($l['member_name'])?></td><td class="book-title"><?=e($l['book_title'])?></td><td><?=e($l['loan_date'])?></td><td><?=e($l['due_date'])?></td><td><?=e($l['return_date']??'-')?></td><td><span class="badge <?=$l['status']==='dipinjam'?'orange':'green'?>"><?=e(ucfirst($l['status']))?></span></td><?php if(!$mine):?><td><?php if($l['status']==='dipinjam'):?><form method="post"><input type="hidden" name="action" value="return"><input type="hidden" name="id" value="<?=$l['id']?>"><button class="btn btn-success">Kembalikan</button></form><?php else:?>-<?php endif;?></td><?php endif;?></tr><?php endforeach;?>
<?php if(!$loans):?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php endif;?></tbody></table></div></section>
<?php include 'includes/footer.php';?>
