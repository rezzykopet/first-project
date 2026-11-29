<?php
require_once __DIR__.'/config/functions.php';require_role('siswa');
$name=$pdo->query("SELECT setting_value FROM class_settings WHERE setting_key='qris_image'")->fetchColumn();
if(!$name||!is_file(QR_DIR.$name)){http_response_code(404);exit('QRIS belum tersedia.');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file(QR_DIR.$name);header('Content-Type: '.$mime);header('X-Content-Type-Options: nosniff');readfile(QR_DIR.$name);
