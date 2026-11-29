<?php
require_once __DIR__ . '/../config/functions.php';
require_role('bendahara');
$pageTitle = 'Import Excel Siswa';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if (!is_file(dirname(__DIR__) . '/vendor/autoload.php')) {
            throw new RuntimeException('Pasang library dengan: composer require phpoffice/phpspreadsheet phpmailer/phpmailer');
        }
        require_once dirname(__DIR__) . '/vendor/autoload.php';
        if (empty($_FILES['excel']) || $_FILES['excel']['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Pilih file Excel terlebih dahulu.');
        if ($_FILES['excel']['size'] > 5 * 1024 * 1024) throw new RuntimeException('Ukuran maksimal 5 MB.');
        if (strtolower(pathinfo($_FILES['excel']['name'], PATHINFO_EXTENSION)) !== 'xlsx') throw new RuntimeException('Hanya file .xlsx yang diterima.');

        $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($_FILES['excel']['tmp_name'])->getActiveSheet()->toArray(null, true, true, false);
        if (count($rows) < 2) throw new RuntimeException('File tidak memiliki data siswa.');
        $insertUser = $pdo->prepare("INSERT INTO users(username,password,name,role) VALUES(?,?,?,'siswa')");
        $insertStudent = $pdo->prepare("INSERT INTO students(user_id,attendance_no,name,email,class_name) VALUES(?,?,?,?,?)");
        $pdo->beginTransaction();
        $count = 0;

        foreach (array_slice($rows, 1) as $i => $row) {
            $attendance = (int)($row[0] ?? 0);
            $name = trim((string)($row[1] ?? ''));
            $email = trim((string)($row[2] ?? ''));
            $username = trim((string)($row[3] ?? ''));
            $password = (string)($row[4] ?? '');
            $className = trim((string)($row[5] ?? ''));
            if ($attendance === 0 && $name === '' && $email === '' && $username === '' && $password === '') continue;
            if ($attendance < 1 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $username === '' || strlen($password) < 8) {
                throw new RuntimeException('Periksa baris Excel ke-' . ($i + 2) . ': absen, nama, email, username, dan password wajib valid; password minimal 8 karakter.');
            }
            $insertUser->execute([$username, password_hash($password, PASSWORD_DEFAULT), $name]);
            $insertStudent->execute([(int)$pdo->lastInsertId(), $attendance, $name, $email, $className ?: null]);
            $count++;
        }
        $pdo->commit();
        log_activity($pdo, 'Import siswa Excel', $count . ' siswa');
        flash('success', "Import berhasil: {$count} siswa ditambahkan.");
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash('danger', 'Import gagal: ' . $e->getMessage());
    }
    redirect('admin/import_students.php');
}
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><h3>Import data siswa dari Excel</h3><p>Unggah file .xlsx dengan susunan kolom yang ditentukan.</p></div></div>
<div class="panel form-panel">
  <div class="alert alert-info">Urutan kolom wajib: <b>Absen, Nama, Email, Username, Password, Kelas</b>. Baris pertama adalah judul kolom. Password minimal 8 karakter.</div>
  <p><a class="text-link" href="../assets/template_siswa.csv" download>Unduh contoh susunan kolom CSV</a>, buka dengan Excel, lalu simpan sebagai .xlsx.</p>
  <form method="post" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label class="span-2">File Excel (.xlsx), maksimal 5 MB<input type="file" name="excel" accept=".xlsx" required></label>
    <div class="form-actions"><button class="btn btn-primary">Import siswa</button></div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
