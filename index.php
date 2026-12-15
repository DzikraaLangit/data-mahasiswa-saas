<?php
session_start();
require_once __DIR__ . '/config/database.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$data = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC")->fetchAll();
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <header class="header">
        <div>
            <p class="eyebrow">APLIKASI CRUD</p>
            <h1>Data Mahasiswa</h1>
            <p class="subtitle">Kelola data mahasiswa dengan mudah.</p>
        </div>
        <a class="button" href="tambah.php">+ Tambah Mahasiswa</a>
    </header>

    <?php if ($pesan): ?>
        <div class="alert"><?= e($pesan) ?></div>
    <?php endif; ?>

    <section class="panel">
        <h2>Daftar Mahasiswa</h2>
        <?php if (count($data) === 0): ?>
            <p class="empty">Belum ada data mahasiswa.</p>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>No.</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($data as $i => $m): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($m['nim']) ?></td>
                        <td><?= e($m['nama']) ?></td>
                        <td><?= e($m['jurusan']) ?></td>
                        <td class="actions">
                            <a class="button small secondary" href="edit.php?id=<?= (int) $m['id'] ?>">Edit</a>
                            <form action="hapus.php" method="post" onsubmit="return confirm('Hapus data ini?')">
                                <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                <button class="button small danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
    <footer>Data Mahasiswa · PHP, MySQL, dan Composer</footer>
</main>
</body>
</html>
