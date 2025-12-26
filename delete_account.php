<?php
session_start();
include 'components/connection.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Hapus data yang terkait dengan akun pengguna di tabel orders
$delete_orders_query = $conn->prepare("DELETE FROM orders WHERE users_id = ?");
$delete_orders_query->bind_param("i", $user_id);
$delete_orders_query->execute();
$delete_orders_query->close();

// Hapus data yang terkait dengan akun pengguna di tabel wishlist
$delete_wishlist_query = $conn->prepare("DELETE FROM wishlist WHERE users_id = ?");
$delete_wishlist_query->bind_param("i", $user_id);
$delete_wishlist_query->execute();
$delete_wishlist_query->close();

// Hapus akun pengguna dari tabel users
$delete_user_query = $conn->prepare("DELETE FROM users WHERE id = ?");
$delete_user_query->bind_param("i", $user_id);

if ($delete_user_query->execute()) {
    // Hapus session dan redirect ke halaman login
    session_destroy();
    echo "<script>alert('Akun dan data terkait berhasil dihapus.'); window.location.href='login.php';</script>";
} else {
    echo "<script>alert('Terjadi kesalahan saat menghapus akun.'); window.location.href='profile.php';</script>";
}

// Tutup koneksi
$delete_user_query->close();
$conn->close();
?>
