<?php
// Konfigurasi koneksi database

$host     = "localhost";       // Biasanya localhost untuk XAMPP/Laragon
$username = "root";           // Username default phpMyAdmin
$password = "";                // Kosong jika belum diset
$database = "umkm.com";        // Nama database

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
