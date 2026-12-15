<?php
session_start();
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$m = $stmt->fetch();
if (!$m) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nim === '' || $nama === '' || $jurusan === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        try {
            $update = $pdo->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?");
            $update->execute([$nim, $nama, $jurusan, $id]);
            $_SESSION['pesan'] = 'Data mahasiswa berhasil diperbarui.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Data gagal diperbarui. Pastikan NIM belum digunakan.';
        }
    }
}
function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container narrow">
    <a class="back" href="index.php">← Kembali</a>
    <section class="panel">
        <h1>Edit Mahasiswa</h1>
        <p class="subtitle">Perbarui informasi mahasiswa.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="data-form">
            <label>NIM<input name="nim" value="<?= e($_POST['nim'] ?? $m['nim']) ?>" required></label>
            <label>Nama<input name="nama" value="<?= e($_POST['nama'] ?? $m['nama']) ?>" required></label>
            <label>Jurusan<input name="jurusan" value="<?= e($_POST['jurusan'] ?? $m['jurusan']) ?>" required></label>
            <button class="button" type="submit">Simpan Perubahan</button>
        </form>
    </section>
</main>
</body>
</html>
