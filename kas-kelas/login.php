<?php
require_once __DIR__ . '/config/functions.php';
if (current_user()) redirect(current_user()['role']==='bendahara'?'admin/dashboard.php':'siswa/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, username, password, name, role FROM users WHERE username=? AND is_active=1');
    $stmt->execute([$username]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        redirect($u['role']==='bendahara'?'admin/dashboard.php':'siswa/dashboard.php');
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · Kas Kelas</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-body">
<div class="login-wrap">
  <div class="login-art"><div class="brand brand-white"><span class="brand-mark">K</span><span>kas<span class="brand-light">kelas</span></span></div><div class="art-copy"><span class="eyebrow light">TRANSPARAN • PRAKTIS • TERPERCAYA</span><h1>Kelola kas kelas,<br><em>lebih mudah.</em></h1><p>Pantau pembayaran, lihat laporan, dan kelola keuangan kelas dalam satu tempat.</p></div><div class="art-orb orb-one"></div><div class="art-orb orb-two"></div><div class="art-foot">Sistem Informasi Kas Kelas</div></div>
  <div class="login-panel"><div class="login-card"><div class="login-icon">↗</div><span class="eyebrow">SELAMAT DATANG</span><h2>Masuk ke akunmu</h2><p class="muted">Gunakan akun yang diberikan bendahara.</p>
  <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required autocomplete="username" placeholder="Masukkan username"></label><label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"></label><button class="btn btn-primary btn-block">Masuk <span>→</span></button></form><div class="login-note">Belum memiliki akun? Hubungi bendahara kelas.</div></div></div>
</div></body></html>
