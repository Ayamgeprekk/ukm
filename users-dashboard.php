<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

$total_buku = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM buku WHERE stok > 0"))[0];
$peminjaman_aktif = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM peminjaman WHERE id_user=" . $_SESSION['id'] . " AND status='Dipinjam'"))[0];
?>

<?php $page_title = "Dashboard User";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Dashboard User</h2>
    <p>Selamat datang, <?php echo $_SESSION['nama']; ?>!</p>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3><?php echo $total_buku; ?></h3>
            <p>Buku Tersedia</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $peminjaman_aktif; ?></h3>
            <p>Peminjaman Aktif</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h3>Buku Populer</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT judul, penulis, stok FROM buku WHERE stok > 0 ORDER BY id_buku DESC LIMIT 5");
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                                <td><?php echo $row['stok']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <h3>Peminjaman Aktif</h3>
            <?php if ($peminjaman_aktif == 0): ?>
                <p>Tidak ada peminjaman aktif.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($conn, "SELECT tanggal_pinjam, status FROM peminjaman WHERE id_user=" . $_SESSION['id'] . " AND status='Dipinjam' ORDER BY tanggal_pinjam DESC");
                            while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td><span style="color: #dc3545; font-weight: bold;">Dipinjam</span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>