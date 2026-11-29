<?php
require_once __DIR__.'/config/functions.php';require_login();
$type=$_GET['type']??'personal';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="rekap-kas-'.date('Ymd').'.csv"');
$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
if($type==='class'){
    fputcsv($out,['No Absen','Nama','Jumlah Pembayaran Disetujui','Total Nominal']);
    $rows=$pdo->query("SELECT s.attendance_no,s.name,COUNT(p.id) cnt,COALESCE(SUM(p.amount),0) total FROM students s LEFT JOIN payment_transactions p ON p.student_id=s.id AND p.status='approved' GROUP BY s.id ORDER BY s.attendance_no")->fetchAll();
    foreach($rows as $r)fputcsv($out,[$r['attendance_no'],$r['name'],$r['cnt'],$r['total']]);
}elseif($type==='personal'){
    if(current_user()['role']==='bendahara' && isset($_GET['student']))$sid=(int)$_GET['student'];else $sid=student_id($pdo);
    fputcsv($out,['Tanggal','Tagihan','Metode','Nominal','Status']);
    $st=$pdo->prepare("SELECT p.created_at,a.title,p.payment_method,p.amount,p.status FROM payment_transactions p JOIN student_bills b ON b.id=p.bill_id JOIN cash_announcements a ON a.id=b.announcement_id WHERE p.student_id=? ORDER BY p.created_at DESC");$st->execute([$sid]);foreach($st as $r)fputcsv($out,$r);
}else{http_response_code(400);exit('Jenis laporan tidak valid.');}
fclose($out);exit;
