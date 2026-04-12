<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header('Location: ../../login.php');
    exit;
}
require_once '../includes/koneksi.php';

$id_user = $_SESSION['id'];
$message = '';

// Handle peminjaman
if ($_POST && isset($_POST['pinjam'])) {
    $id_peminjaman = uniqid('pinjam_', true);
    $tanggal_pinjam = date('Y-m-d H:i:s');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

    // Insert peminjaman
    $stmt = $conn->prepare("INSERT INTO peminjaman (id_peminjaman, id_user, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'Dipinjam')");
    $stmt->bind_param("siss", $id_peminjaman, $id_user, $tanggal_pinjam, $tanggal_kembali);
    $insert_ok = $stmt->execute();
    $stmt->close();
    if ($insert_ok) {
        $success = true;
        // Insert detail peminjaman dan kurangi stok
        foreach ($_POST['jumlah'] as $id_buku => $jumlah) {
            if (isset($_POST['selected_buku'][$id_buku]) && $jumlah > 0 && is_numeric($jumlah)) {
                $jumlah = (int)$jumlah;
                // Check stok
                $stmt = $conn->prepare("SELECT stok FROM buku WHERE id_buku = ?");
                $stmt->bind_param("i", $id_buku);
                $stmt->execute();
                $stok_result = $stmt->get_result();
                $stok_row = $stok_result->fetch_row();
                $stok = $stok_row ? (int)$stok_row[0] : 0;
                $stmt->close();

                if ($stok >= $jumlah) {
                    $stmt = $conn->prepare("INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES (?, ?, ?)");
                    $stmt->bind_param("iii", $id_peminjaman, $id_buku, $jumlah);
                    $stmt->execute();
                    $stmt->close();

                    $stmt = $conn->prepare("UPDATE buku SET stok = stok - ? WHERE id_buku = ?");
                    $stmt->bind_param("ii", $jumlah, $id_buku);
                    $stmt->execute();
                    $stmt->close();
                } else {
                    $success = false;
                }
            }
        }

        if ($success) {
            $message = '<div class="alert alert-success">Peminjaman berhasil! Silakan ke admin untuk konfirmasi.</div>';
        } else {
            $message = '<div class="alert alert-danger">Error: Stok tidak mencukupi atau data invalid!</div>';
            // Rollback - hapus peminjaman
            $stmt = $conn->prepare("DELETE FROM detail_peminjaman WHERE id_peminjaman = ?");
            $stmt->bind_param("s", $id_peminjaman);
            $stmt->execute();
            $stmt->close();
            $stmt = $conn->prepare("DELETE FROM peminjaman WHERE id_peminjaman = ?");
            $stmt->bind_param("s", $id_peminjaman);
            $stmt->execute();
            $stmt->close();
            // Restore stok if needed (loop detail first, but simplified)
        }
    } else {
        $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
    }
}

// Get buku tersedia
$buku_list = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul");
?>

<?php $page_title = "Pinjam Buku";
include '../includes/header.php'; ?>

<div class="card">
    <h2>Pinjam Buku</h2>
    <?php echo $message ?? ''; ?>

    <form method="POST">
        <table class="table">
            <thead>
                <tr>
                    <th>Pilih</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok Tersedia</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($buku_list)): ?>
                    <tr>
                        <td><input type="checkbox" class="book-checkbox" data-id="<?php echo $row['id_buku']; ?>"></td>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                        <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                        <td><?php echo $row['tahun_terbit']; ?></td>
                        <td><strong><?php echo $row['stok']; ?></strong></td>
                        <td>
                            <input type="number" class="jumlah-input" name="jumlah[<?php echo $row['id_buku']; ?>]" min="1" max="<?php echo $row['stok']; ?>" style="width: 80px;" disabled>
                            <input type="hidden" name="selected_buku[<?php echo $row['id_buku']; ?>]" value="0">
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <button type="submit" name="pinjam" class="btn btn-primary">Proses Peminjaman</button>
    </form>

    <script>
        document.querySelectorAll('.book-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                var id = this.dataset.id;
                var input = document.querySelector('[name="jumlah[' + id + ']"]');
                input.disabled = !this.checked;
                if (this.checked) {
                    input.value = 1;
                }
            });
        });
    </script>
</div>

<?php include '../includes/footer.php'; ?>