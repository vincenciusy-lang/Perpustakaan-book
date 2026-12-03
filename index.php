<?php
require_once 'config/database.php'; require_once 'includes/auth.php'; require_login();
$pageTitle='Dashboard';
$totalBooks=(int)$pdo->query("SELECT COALESCE(SUM(stock),0) FROM books")->fetchColumn();
$totalTitles=(int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMembers=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='anggota'")->fetchColumn();
$activeLoans=(int)$pdo->query("SELECT COUNT(*) FROM loans WHERE status='dipinjam'")->fetchColumn();
$recent=$pdo->query("SELECT l.*,u.name member_name,b.title book_title FROM loans l JOIN users u ON l.user_id=u.id JOIN books b ON l.book_id=b.id ORDER BY l.id DESC LIMIT 7")->fetchAll();
include 'includes/header.php';
?>
<section class="welcome"><div class="welcome-copy"><span class="chip">Halo, <?= e(ucfirst(current_user()['role'])) ?></span><h2>Selamat datang, <?= e(current_user()['name']) ?>!</h2><p>Kelola koleksi, anggota, dan transaksi perpustakaan dari satu tempat.</p><a class="btn btn-gold" href="books.php">Jelajahi katalog <?= icon('arrow',16) ?></a></div><img class="welcome-img" src="assets/img/hero-books.svg" alt=""></section>
<div class="stats">
 <div class="stat s-green"><div class="stat-ico"><?= icon('book',22) ?></div><div class="stat-label">Total Judul Buku</div><div class="stat-value"><?= $totalTitles ?></div><div class="stat-note">Koleksi terdaftar</div></div>
 <div class="stat s-gold"><div class="stat-ico"><?= icon('layers',22) ?></div><div class="stat-label">Total Stok Buku</div><div class="stat-value"><?= $totalBooks ?></div><div class="stat-note">Eksemplar tersedia</div></div>
 <div class="stat s-sage"><div class="stat-ico"><?= icon('users',22) ?></div><div class="stat-label">Anggota</div><div class="stat-value"><?= $totalMembers ?></div><div class="stat-note">Akun anggota terdaftar</div></div>
 <div class="stat s-terra"><div class="stat-ico"><?= icon('swap',22) ?></div><div class="stat-label">Sedang Dipinjam</div><div class="stat-value"><?= $activeLoans ?></div><div class="stat-note">Belum dikembalikan</div></div>
</div>
<section class="panel"><div class="panel-head"><h3>Transaksi Terbaru</h3><a class="btn btn-light" href="history.php">Lihat semua</a></div>
<div class="table-wrap"><table><thead><tr><th>ANGGOTA</th><th>JUDUL BUKU</th><th>TGL PINJAM</th><th>JATUH TEMPO</th><th>STATUS</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?=e($r['member_name'])?></td><td class="book-title"><?=e($r['book_title'])?></td><td><?=e($r['loan_date'])?></td><td><?=e($r['due_date'])?></td><td><span class="badge <?=$r['status']==='dipinjam'?'orange':'green'?>"><?=e(ucfirst($r['status']))?></span></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi peminjaman.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php include 'includes/footer.php'; ?>
