<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
$user = current_user();
$flash = get_flash();
$isAdmin = $user['role'] === 'bendahara';
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= BASE_URL ?>/<?= $isAdmin?'admin/dashboard.php':'siswa/dashboard.php' ?>">
    <span class="brand-mark">K</span><span>kas<span class="brand-light">kelas</span></span>
  </a>
  <div class="side-caption">MENU UTAMA</div>
  <nav class="nav-menu">
    <?php if ($isAdmin): ?>
      <a href="<?= BASE_URL ?>/admin/dashboard.php"><span>▦</span> Dashboard</a>
      <a href="<?= BASE_URL ?>/admin/students.php"><span>♙</span> Data Siswa</a>
      <a href="<?= BASE_URL ?>/admin/import_students.php"><span>⇧</span> Import Excel</a>
      <a href="<?= BASE_URL ?>/admin/announcements.php"><span>＋</span> Penarikan Kas</a>
      <a href="<?= BASE_URL ?>/admin/payments.php"><span>⇄</span> Verifikasi Pembayaran</a>
      <a href="<?= BASE_URL ?>/admin/expenses.php"><span>↗</span> Pengeluaran</a>
      <a href="<?= BASE_URL ?>/admin/reports.php"><span>▤</span> Rekap & Excel</a>
      <a href="<?= BASE_URL ?>/admin/settings.php"><span>⚙</span> Pengaturan QRIS</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/siswa/dashboard.php"><span>▦</span> Dashboard</a>
      <a href="<?= BASE_URL ?>/siswa/bills.php"><span>▣</span> Tagihan Saya</a>
      <a href="<?= BASE_URL ?>/siswa/history.php"><span>◷</span> Riwayat Saya</a>
      <a href="<?= BASE_URL ?>/siswa/class_report.php"><span>▤</span> Rekap Kas Kelas</a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-bottom">
    <div class="help-card"><div class="help-icon">✦</div><b>Butuh bantuan?</b><p>Hubungi bendahara kelas jika ada kendala pembayaran.</p></div>
    <a class="logout-link" href="<?= BASE_URL ?>/logout.php">↪ Keluar</a>
  </div>
</aside>
<main class="main-area">
  <header class="topbar">
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <div><div class="eyebrow">SISTEM INFORMASI KAS</div><h1><?= e($pageTitle) ?></h1></div>
    <div class="profile"><div class="avatar"><?= e(strtoupper(substr($user['name'],0,1))) ?></div><div><b><?= e($user['name']) ?></b><small><?= $isAdmin?'Bendahara':'Siswa' ?></small></div></div>
  </header>
  <section class="content">
    <?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
