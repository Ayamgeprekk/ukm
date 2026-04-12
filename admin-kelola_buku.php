<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

// Handle form actions
$message = '';
if ($_POST) {
    if (isset($_POST['tambah'])) {
        $judul = mysqli_real_escape_string($conn, $_POST['judul']);
        $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
        $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
        $tahun = (int)$_POST['tahun_terbit'];
        $stok = (int)$_POST['stok'];

        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES ('$judul', '$penulis', '$penerbit', $tahun, $stok)";
        if (mysqli_query($conn, $query)) {
            $message = '<div class="alert alert-success">Buku berhasil ditambahkan!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
        }
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id_buku'];
        $judul = mysqli_real_escape_string($conn, $_POST['judul']);
        $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
        $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
        $tahun = (int)$_POST['tahun_terbit'];
        $stok = (int)$_POST['stok'];

        $query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit=$tahun, stok=$stok WHERE id_buku=$id";
        if (mysqli_query($conn, $query)) {
            $message = '<div class="alert alert-success">Buku berhasil diupdate!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
        }
    }
}

// Handle delete
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM buku WHERE id_buku=$id";
    if (mysqli_query($conn, $query)) {
        $message = '<div class="alert alert-success">Buku berhasil dihapus!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
    }
}

// Get buku data
$buku_list = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
$edit_buku = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku=$id");
    $edit_buku = mysqli_fetch_assoc($result);
}
?>

<?php $page_title = "Kelola Buku";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Kelola Buku</h2>
    <?php echo $message ?? ''; ?>

    <!-- Form Tambah/Edit -->
    <form method="POST" style="margin-bottom: 2rem;">
        <?php if ($edit_buku): ?>
            <input type="hidden" name="id_buku" value="<?php echo $edit_buku['id_buku']; ?>">
            <button type="submit" name="edit" class="btn btn-primary">Update Buku</button>
            <a href="dashboard.php" class="btn">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah Buku</button>
        <?php endif; ?>

        <div class="form-group">
            <label>Judul:</label>
            <input type="text" name="judul" value="<?php echo $edit_buku['judul'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Penulis:</label>
            <input type="text" name="penulis" value="<?php echo $edit_buku['penulis'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Penerbit:</label>
            <input type="text" name="penerbit" value="<?php echo $edit_buku['penerbit'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Tahun Terbit:</label>
            <input type="number" name="tahun_terbit" value="<?php echo $edit_buku['tahun_terbit'] ?? ''; ?>" min="1900" max="<?php echo date('Y'); ?>" required>
        </div>
        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" value="<?php echo $edit_buku['stok'] ?? ''; ?>" min="0" required>
        </div>
    </form>

    <!-- Daftar Buku -->
    <h3>Daftar Buku</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($buku_list)): ?>
                <tr>
                    <td><?php echo $row['id_buku']; ?></td>
                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                    <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                    <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                    <td><?php echo $row['tahun_terbit']; ?></td>
                    <td><strong><?php echo $row['stok']; ?></strong></td>
                    <td>
                        <a href="?edit=<?php echo $row['id_buku']; ?>" class="btn btn-warning">Edit</a>
                        <a href="?hapus=<?php echo $row['id_buku']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>