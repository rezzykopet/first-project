<?php
require_once __DIR__ . '/config.php';

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) redirect('login.php');
}
function require_role(string $role): void {
    require_login();
    if ((current_user()['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Permintaan tidak valid. Muat ulang halaman.');
        }
    }
}
function money($amount): string { return 'Rp' . number_format((float)$amount, 0, ',', '.'); }
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type','message'); }
function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function log_activity(PDO $pdo, string $action, string $detail = ''): void {
    $stmt = $pdo->prepare('INSERT INTO activity_logs(user_id, action, detail) VALUES(?,?,?)');
    $stmt->execute([current_user()['id'] ?? null, $action, $detail]);
}
function student_id(PDO $pdo): int {
    $stmt = $pdo->prepare('SELECT id FROM students WHERE user_id = ?');
    $stmt->execute([current_user()['id']]);
    $id = $stmt->fetchColumn();
    if (!$id) { http_response_code(403); exit('Profil siswa belum terhubung. Hubungi bendahara.'); }
    return (int)$id;
}
function upload_image(string $field, string $directory): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('File gagal diunggah atau ukurannya melebihi 3 MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('File harus berupa JPG, PNG, atau WEBP.');
    if (!is_dir($directory)) mkdir($directory, 0750, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . $name)) {
        throw new RuntimeException('Tidak dapat menyimpan file.');
    }
    return $name;
}
function approved_balance(PDO $pdo): float {
    $in = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payment_transactions WHERE status='approved'")->fetchColumn();
    $out = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses")->fetchColumn();
    return $in - $out;
}
function status_badge(string $status): string {
    $map = ['approved'=>'success','pending'=>'warning','rejected'=>'danger','unpaid'=>'muted'];
    $labels = ['approved'=>'Disetujui','pending'=>'Menunggu','rejected'=>'Ditolak','unpaid'=>'Belum bayar'];
    return '<span class="badge badge-'.($map[$status] ?? 'muted').'">'.e($labels[$status] ?? $status).'</span>';
}
