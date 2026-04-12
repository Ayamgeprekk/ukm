<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

$total_buku = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM buku"))[0];
$total_peminjaman = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM peminjaman WHERE status='Dipinjam'"))[0];
$total_user = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM user"))[0];
?>

<?php $page_title = "Dashboard Admin";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <?php echo $_SESSION['nama']; ?>!</p>

    <div class="dashboard-stats">
        <div class="stat-card">
            <h3><?php echo $total_buku; ?></h3>
            <p>Total Buku</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_peminjaman; ?></h3>
            <p>Peminjaman Aktif</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_user; ?></h3>
            <p>Total User</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h3>Buku Terbaru</h3>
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
                        $result = mysqli_query($conn, "SELECT judul, penulis, stok FROM buku ORDER BY id_buku DESC LIMIT 5");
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
            <h3>Peminjaman Terbaru</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT u.nama_lengkap, p.tanggal_pinjam, p.status 
                                                       FROM peminjaman p JOIN user u ON p.id_user = u.id_user 
                                                       ORDER BY p.id_peminjaman DESC LIMIT 5");
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                <td><span style="color: <?php echo $row['status'] == 'Dipinjam' ? '#dc3545' : '#28a745'; ?>; font-weight: bold;"><?php echo $row['status']; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>