<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_form.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Update status produk menjadi aktif
    $query = "UPDATE products SET status = 'aktif' WHERE id = $id AND status = 'pending'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['message'] = "Produk berhasil disetujui.";
    } else {
        $_SESSION['message'] = "Gagal menyetujui produk.";
    }
}

header("Location: validasi_produk.php");
exit;
?>
