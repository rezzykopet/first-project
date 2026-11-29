<?php
require_once __DIR__.'/../config/functions.php';require_once __DIR__.'/../config/email.php';require_role('bendahara');$pageTitle='Penarikan Kas';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();try{$title=trim($_POST['title']);$amount=(int)$_POST['amount'];$due=$_POST['due_date']?:null;$desc=trim($_POST['description']);if(!$title||$amount<1)throw new RuntimeException('Judul dan nominal harus diisi.');$pdo->beginTransaction();$st=$pdo->prepare('INSERT INTO cash_announcements(title,amount,due_date,description,created_by) VALUES(?,?,?,?,?)');$st->execute([$title,$amount,$due,$desc,current_user()['id']]);$aid=(int)$pdo->lastInsertId();$students=$pdo->query('SELECT id,name,email FROM students')->fetchAll();$bill=$pdo->prepare("INSERT INTO student_bills(student_id,announcement_id,amount,due_date,status) VALUES(?,?,?,?,'unpaid')");foreach($students as $s)$bill->execute([$s['id'],$aid,$amount,$due]);$pdo->commit();
$sent=0;$failed=0;
foreach($students as $recipient){
    if(empty($recipient['email'])){$failed++;continue;}
    $body=email_layout('Tagihan kas baru', '<p>Halo '.e($recipient['name']).',</p><p>Bendahara telah membuat tagihan baru:</p><p><b>'.e($title).'</b><br>Nominal: <b>'.money($amount).'</b><br>Tenggat: '.e($due?:'Tidak ditentukan').'</p><p>Silakan login ke website Kas Kelas untuk melihat tagihan dan mengajukan pembayaran.</p>');
    $subject='Pemberitahuan tagihan kas: '.$title;
    $ok=send_class_email($recipient['email'],$recipient['name'],$subject,$body);
    $pdo->prepare('INSERT INTO email_logs(student_id,recipient_email,subject,status) VALUES(?,?,?,?)')->execute([$recipient['id'],$recipient['email'],$subject,$ok?'sent':'failed']);
    if($ok)$sent++;else $failed++;
}
log_activity($pdo,'Buat penarikan kas',$title.' - '.money($amount));flash("success","Tagihan diterbitkan. Email terkirim: {$sent}; gagal/tidak tersedia: {$failed}. Periksa konfigurasi SMTP Gmail.");}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('danger',$e->getMessage());}redirect('admin/announcements.php');}
$rows=$pdo->query('SELECT a.*, (SELECT COUNT(*) FROM student_bills b WHERE b.announcement_id=a.id) recipients FROM cash_announcements a ORDER BY a.created_at DESC')->fetchAll();
require __DIR__.'/../includes/header.php'; ?>
<div class="section-heading"><div><h3>Buat penarikan baru</h3><p>Satu pengumuman akan membuat tagihan untuk seluruh siswa aktif.</p></div></div>
<div class="panel form-panel"><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label class="span-2">Judul penarikan<input name="title" placeholder="Contoh: Kas Bulan Desember" required></label><label>Nominal (Rp)<input type="number" name="amount" min="1" placeholder="5000" required></label><label>Tenggat pembayaran<input type="date" name="due_date"></label><label class="span-2">Keterangan<textarea name="description" rows="3" placeholder="Keterangan tambahan..."></textarea></label><div class="form-actions"><button class="btn btn-primary">Terbitkan tagihan →</button></div></form></div>
<div class="section-heading"><div><h3>Riwayat penarikan</h3><p>Daftar pengumuman yang pernah dibuat.</p></div></div><div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Judul</th><th>Nominal</th><th>Tenggat</th><th>Tagihan dibuat</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><b><?= e($r['title']) ?></b><small class="cell-sub"><?= e($r['description']) ?></small></td><td><?= money($r['amount']) ?></td><td><?= e($r['due_date']??'-') ?></td><td><?= (int)$r['recipients'] ?> siswa</td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
