<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

// Filter data
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where = '';
if ($filter == 'dipinjam') $where = "WHERE status='Dipinjam'";
elseif ($filter == 'dikembalikan') $where = "WHERE status='Dikembalikan'";

$query = "SELECT p.*, u.nama_lengkap 
          FROM peminjaman p 
          JOIN user u ON p.id_user = u.id_user 
          $where 
          ORDER BY p.tanggal_pinjam DESC";
$result = mysqli_query($conn, $query);
?>

<?php $page_title = "Laporan Peminjaman";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Laporan Peminjaman</h2>

    <div style="margin-bottom: 2rem;">
        <a href="?filter=semua" class="btn <?php echo $filter == 'semua' ? 'btn-primary' : 'btn-info'; ?>">Semua</a>
        <a href="?filter=dipinjam" class="btn <?php echo $filter == 'dipinjam' ? 'btn-primary' : 'btn-info'; ?>">Dipinjam</a>
        <a href="?filter=dikembalikan" class="btn <?php echo $filter == 'dikembalikan' ? 'btn-primary' : 'btn-info'; ?>">Dikembalikan</a>
    </div>

    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Peminjaman</th>
                    <th>User</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Detail Buku</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id_peminjaman']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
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
                                $details[] = $d['judul'] . ' (' . $d['jumlah'] . ')';
                            }
                            echo implode(', ', $details) ?: '-';
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>