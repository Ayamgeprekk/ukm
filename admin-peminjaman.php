<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

// Handle update status
$message = '';
if (isset($_POST['kembalikan'])) {
    $id_peminjaman = (int)$_POST['id_peminjaman'];

    // Get detail peminjaman untuk update stok buku
    $detail_query = "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_peminjaman=$id_peminjaman";
    $detail_result = mysqli_query($conn, $detail_query);

    while ($detail = mysqli_fetch_assoc($detail_result)) {
        $id_buku = $detail['id_buku'];
        $jumlah = $detail['jumlah'];
        // Tambah stok kembali
        mysqli_query($conn, "UPDATE buku SET stok = stok + $jumlah WHERE id_buku = $id_buku");
    }

    // Update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman SET status='Dikembalikan' WHERE id_peminjaman=$id_peminjaman");
    $message = '<div class="alert alert-success">Status peminjaman berhasil diupdate!</div>';
}

// Get peminjaman data
$peminjaman_list = mysqli_query($conn, "SELECT p.*, u.nama_lengkap 
                                        FROM peminjaman p 
                                        JOIN user u ON p.id_user = u.id_user 
                                        ORDER BY p.tanggal_pinjam DESC");
?>

<?php $page_title = "Kelola Peminjaman";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Kelola Peminjaman</h2>
    <?php echo $message ?? ''; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($peminjaman_list)): ?>
                <tr style="background: <?php echo $row['status'] == 'Dipinjam' ? '#fff3cd' : '#d4edda'; ?>">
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
                        <?php if ($row['status'] == 'Dipinjam'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id_peminjaman" value="<?php echo $row['id_peminjaman']; ?>">
                                <button type="submit" name="kembalikan" class="btn btn-success" onclick="return confirm('Konfirmasi buku sudah dikembalikan? Stok akan ditambah kembali.')">
                                    Tandai Dikembalikan
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>