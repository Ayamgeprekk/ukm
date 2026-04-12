<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

$id_user = $_SESSION['id'];

$query = "SELECT p.*, u.nama_lengkap 
          FROM peminjaman p 
          JOIN user u ON p.id_user = u.id_user 
          WHERE p.id_user = $id_user 
          ORDER BY p.tanggal_pinjam DESC";

$result = mysqli_query($conn, $query);
?>

<?php $page_title = "Riwayat Peminjaman";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Riwayat Peminjaman Saya</h2>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>Tidak ada riwayat peminjaman.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Peminjaman</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Buku yang Dipinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr style="background: <?php echo $row['status'] == 'Dipinjam' ? '#fff3cd' : '#d4edda'; ?>">
                            <td><?php echo $row['id_peminjaman']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td><?php echo $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-'; ?></td>
                            <td>
                                <span style="font-weight: bold; 
                                         color: <?php echo $row['status'] == 'Dipinjam' ? '#dc3545' : '#28a745'; ?>;">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $detail_query = "SELECT b.judul, d.jumlah FROM detail_peminjaman d JOIN buku b ON d.id_buku = b.id_buku WHERE d.id_peminjaman = " . $row['id_peminjaman'];
                                $detail_result = mysqli_query($conn, $detail_query);
                                $details = [];
                                while ($d = mysqli_fetch_assoc($detail_result)) {
                                    $details[] = $d['judul'] . ' x' . $d['jumlah'];
                                }
                                echo implode(', ', $details);
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>