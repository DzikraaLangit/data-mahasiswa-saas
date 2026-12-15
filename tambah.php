<?php
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';
$nim = $nama = $jurusan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nim === '' || $nama === '' || $jurusan === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)");
            $stmt->execute([$nim, $nama, $jurusan]);
            $_SESSION['pesan'] = 'Data mahasiswa berhasil ditambahkan.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Data gagal disimpan. Pastikan NIM belum digunakan.';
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
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container narrow">
    <a class="back" href="index.php">← Kembali</a>
    <section class="panel">
        <h1>Tambah Mahasiswa</h1>
        <p class="subtitle">Masukkan informasi mahasiswa.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="data-form">
            <label>NIM<input name="nim" value="<?= e($nim) ?>" required></label>
            <label>Nama<input name="nama" value="<?= e($nama) ?>" required></label>
            <label>Jurusan<input name="jurusan" value="<?= e($jurusan) ?>" required></label>
            <button class="button" type="submit">Simpan</button>
        </form>
    </section>
</main>
</body>
</html>
