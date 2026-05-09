<?php
include 'config.php';

// Ambil data dari form
$user_id = $_POST['user_id']; // Ini adalah pemilik produk
$produk_id = $_POST['produk_id'];
$nama_pemesan = $_POST['nama_pemesan'];
$jumlah_produk = $_POST['jumlah_produk'];
$kelas = $_POST['kelas'];
$kontak = $_POST['kontak'];

// Insert ke tabel orders
$query = "INSERT INTO orders (user_id, produk_id, nama_pemesan, jumlah_produk, kelas, kontak)
          VALUES ('$user_id', '$produk_id', '$nama_pemesan', '$jumlah_produk', '$kelas', '$kontak')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Pesanan berhasil dikirim!'); window.location.href='dashboard_pengunjung.php?pesan=sukses';</script>";
} else {
    echo "Gagal memproses pesanan: " . mysqli_error($conn);
}
?>
