<?php
require_once __DIR__ . '/../config/functions.php'; require_role('siswa');
$pageTitle='Dashboard Siswa'; $sid=student_id($pdo);
$q=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM payment_transactions WHERE student_id=? AND status='approved'");$q->execute([$sid]);$paid=(float)$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM payment_transactions WHERE student_id=? AND status='approved'");$q->execute([$sid]);$count=(int)$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM student_bills WHERE student_id=? AND status='unpaid'");$q->execute([$sid]);$unpaid=(int)$q->fetchColumn();
$bills=$pdo->prepare("SELECT b.*,a.title FROM student_bills b JOIN cash_announcements a ON a.id=b.announcement_id WHERE b.student_id=? AND b.status='unpaid' ORDER BY b.created_at DESC");$bills->execute([$sid]);$bills=$bills->fetchAll();
$in=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payment_transactions WHERE status='approved'")->fetchColumn();$out=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses")->fetchColumn();
require __DIR__.'/../includes/header.php'; ?>
<div class="welcome-banner student-banner"><div><span class="eyebrow light">AREA SISWA</span><h2>Hai, <?= e($user['name']) ?>! 👋</h2><p>Pantau tagihan dan riwayat kas milikmu.</p></div><div class="banner-decoration">◎</div></div>
<div class="stats-grid three">
 <div class="stat-card"><div class="stat-top"><span>Total dibayar</span><span class="stat-icon green">✓</span></div><strong><?= money($paid) ?></strong><small><?= $count ?> transaksi disetujui</small></div>
 <div class="stat-card"><div class="stat-top"><span>Tagihan belum lunas</span><span class="stat-icon orange">!</span></div><strong><?= $unpaid ?></strong><small>Perlu ditindaklanjuti</small></div>
 <div class="stat-card"><div class="stat-top"><span>Saldo kas kelas</span><span class="stat-icon blue">◈</span></div><strong><?= money($in-$out) ?></strong><small>Informasi seluruh kelas</small></div>
</div>
<div class="section-heading"><div><h3>Tagihan aktif</h3><p>Pilih tagihan untuk melakukan pembayaran.</p></div><a class="text-link" href="bills.php">Semua tagihan →</a></div>
<div class="bill-grid">
<?php foreach($bills as $b): ?><div class="bill-card"><div class="bill-icon">▣</div><span class="badge badge-warning">Belum dibayar</span><h3><?= e($b['title']) ?></h3><strong><?= money($b['amount']) ?></strong><p>Tenggat: <?= $b['due_date']?e(date('d M Y',strtotime($b['due_date']))):'Tidak ditentukan' ?></p><a class="btn btn-primary btn-block" href="pay.php?bill=<?= (int)$b['id'] ?>">Bayar sekarang →</a></div><?php endforeach; ?>
<?php if(!$bills): ?><div class="panel empty-panel"><div class="empty-icon">✓</div><h3>Tidak ada tagihan aktif</h3><p>Semua tagihanmu sudah diproses atau belum ada penarikan baru.</p></div><?php endif; ?>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
