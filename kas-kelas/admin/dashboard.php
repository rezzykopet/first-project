<?php
require_once __DIR__ . '/../config/functions.php'; require_role('bendahara');
$pageTitle='Dashboard Bendahara';
$students=(int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$income=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payment_transactions WHERE status='approved'")->fetchColumn();
$expense=(float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn();
$pending=(int)$pdo->query("SELECT COUNT(*) FROM payment_transactions WHERE status='pending'")->fetchColumn();
$recent=$pdo->query("SELECT p.*,s.name student_name,s.attendance_no FROM payment_transactions p JOIN students s ON s.id=p.student_id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
require __DIR__.'/../includes/header.php'; ?>
<div class="welcome-banner"><div><span class="eyebrow light">RINGKASAN KEUANGAN</span><h2>Halo, <?= e($user['name']) ?>! 👋</h2><p>Berikut kondisi kas kelas saat ini.</p></div><div class="banner-decoration">✦</div></div>
<div class="stats-grid">
 <div class="stat-card"><div class="stat-top"><span>Total Siswa</span><span class="stat-icon blue">♙</span></div><strong><?= $students ?></strong><small>Siswa terdaftar</small></div>
 <div class="stat-card"><div class="stat-top"><span>Total Pemasukan</span><span class="stat-icon green">↙</span></div><strong><?= money($income) ?></strong><small>Pembayaran disetujui</small></div>
 <div class="stat-card"><div class="stat-top"><span>Total Pengeluaran</span><span class="stat-icon orange">↗</span></div><strong><?= money($expense) ?></strong><small>Pengeluaran tercatat</small></div>
 <div class="stat-card"><div class="stat-top"><span>Menunggu Verifikasi</span><span class="stat-icon purple">◷</span></div><strong><?= $pending ?></strong><small>Perlu diperiksa</small></div>
</div>
<div class="section-heading"><div><h3>Aktivitas pembayaran terbaru</h3><p>Transaksi yang masuk ke sistem.</p></div><a class="text-link" href="payments.php">Lihat semua →</a></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Siswa</th><th>Metode</th><th>Tanggal</th><th>Nominal</th><th>Status</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><b><?= e($r['student_name']) ?></b><small class="cell-sub">Absen <?= e($r['attendance_no']) ?></small></td><td><?= e(strtoupper($r['payment_method'])) ?></td><td><?= e(date('d/m/Y',strtotime($r['created_at']))) ?></td><td><?= money($r['amount']) ?></td><td><?= status_badge($r['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
