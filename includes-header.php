<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Perpustakaan Sekolah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">📚 Perpustakaan Sekolah</div>
                <nav>
                    <ul>
                        <?php if (isset($_SESSION['role'])): ?>
                            <li><a href="../<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">Dashboard</a></li>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <li><a href="../admin/kelola_buku.php">Kelola Buku</a></li>
                                <li><a href="../admin/peminjaman.php">Peminjaman</a></li>
                                <li><a href="../admin/laporan.php">Laporan</a></li>
                            <?php else: ?>
                                <li><a href="../user/pinjam.php">Pinjam Buku</a></li>
                                <li><a href="../user/riwayat.php">Riwayat</a></li>
                            <?php endif; ?>
                            <li><a href="../logout.php">Logout (<?php echo $_SESSION['nama']; ?>)</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">