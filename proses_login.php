<?php
session_start();
require_once 'includes/koneksi.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek admin
    $stmt = $conn->prepare("SELECT id_admin, password, nama_lengkap FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = 'admin';
            $_SESSION['id'] = $row['id_admin'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $stmt->close();
            header('Location: admin/dashboard.php');
            exit;
        }
    }
    $stmt->close();

    // Cek user
    $stmt = $conn->prepare("SELECT id_user, password, nama_lengkap FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = 'user';
            $_SESSION['id'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $stmt->close();
            header('Location: user/dashboard.php');
            exit;
        }
    }
    $stmt->close();

    $_SESSION['error'] = 'Username atau password salah!';
    header('Location: login.php');
}
